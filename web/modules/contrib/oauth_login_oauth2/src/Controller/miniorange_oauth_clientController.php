<?php

namespace Drupal\oauth_login_oauth2\Controller;

use Drupal\Core\Ajax\OpenModalDialogCommand;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Routing\TrustedRedirectResponse;
use Drupal\Core\Url;
use Random\RandomException;
use Symfony\Component\HttpFoundation\Response;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Drupal\Component\Utility\Html;
use Drupal\oauth_login_oauth2\AuthorizationEndpoint;
use Drupal\oauth_login_oauth2\AccessToken;
use Drupal\oauth_login_oauth2\UserResource;
use Drupal\oauth_login_oauth2\Utilities;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Form\formBuilder;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Controller class for this project.
 */
class miniorange_oauth_clientController extends ControllerBase {

  /**
   * The formbuilder property.
   *
   * @var Drupal\Core\Form\formBuilder
   */
  protected $formBuilder;

  /**
   * Constructs a new miniorange_oauth_clientController object.
   */
  public function __construct(FormBuilder $formBuilder) {
    $this->formBuilder = $formBuilder;
  }

  /**
   * {@inheritDoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
          $container->get("form_builder")
      );
  }

  /**
   * This method is to get session, it will verify if the session exist
   * and then generates a new session if none exists.
   *
   * @return mixed
   */
  private static function getSession(): mixed
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    return \Drupal::service('session');
  }

  /**
   * validate the request and decode the state
   *
   * @param array $params query params
   *
   * @return mixed
   */
  private function decodeState(array $params): mixed
  {
    if (empty($params)) {
      throw new AccessDeniedHttpException();
    }
    $session = self::getSession();
    $session_state = $session->get('oauth2state') ?? '';
    $state = json_decode(
      base64_decode(!empty($params['state']) ? $params['state'] : $session_state),
      true);
    if (isset($params['state']) && !empty($session_state) && $params['state'] == $session_state ) {
      return $state;
    }
    if(isset($state['test_sso']) && $state['test_sso']) {
      return ['error' => 'invalid_state', 'error_description' => 'Mismatch is state.'];
    }
    \Drupal::messenger()->addError(t('Something went wrong, Please contact the site administrator.'));
    $response = new RedirectResponse(Url::fromRoute('user.login')->toString());
    $response->send();
    return null;
  }

  /**
   * Implements OAuth2.0 SSO flow.
   *
   * @return RedirectResponse
   *   Returns response object.
   */
  public function miniorange_oauth_client_mo_login() {
    $base_url = \Drupal::request()->getSchemeAndHttpHost().\Drupal::request()->getBasePath();
    $request = \Drupal::request();
    $req_params = $request->query->all();
    $state = $this->decodeState($req_params);
    $code = isset($req_params['code']) ? Html::escape($req_params['code']) : '';
    if (empty($req_params['code']) || isset($state['error'])) {
      Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'Code is not set in the URL. Get parameters: <pre><code>' . print_r($req_params, TRUE) . '</code></pre>');
      Utilities::showErrorMessage($req_params);
    }

    // Getting Access Token.
    $config = \Drupal::config('oauth_login_oauth2.settings');
    $email_attr = $config->get('miniorange_oauth_client_email_attr_val') == 'other' ? $config->get('miniorange_oauth_client_other_field_for_email') : $config->get('miniorange_oauth_client_email_attr_val');
    $callback_url = $config->get('miniorange_auth_client_callback_uri');
    $client_id = $config->get('miniorange_auth_client_client_id');
    $client_secret = Utilities::decrypt($config->get('miniorange_auth_client_client_secret'));
    $access_token_endpoint = $config->get('miniorange_auth_client_access_token_ep');
    $userinfo_endpoint = $config->get('miniorange_auth_client_user_info_ep');
    $parse_from_header = $config->get('miniorange_oauth_send_with_header_oauth');
    $parse_from_body = $config->get('miniorange_oauth_send_with_body_oauth');
    $accessToken = AccessToken::getAccessToken($access_token_endpoint, 'authorization_code', $client_id, $client_secret, $code, $callback_url, $parse_from_header, $parse_from_body);
    Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'Access Token received: ' . $accessToken);
    if (substr($userinfo_endpoint, -1) == "=") {
      $userinfo_endpoint .= $accessToken;
    }
    $resourceOwner = UserResource::getResourceOwner($userinfo_endpoint, $accessToken);
    $resourceOwner = is_array($resourceOwner) ? self::flattenArray($resourceOwner) : [];
    /*
     *  Test Configuration
    */
    if (!empty($state['test_sso'])) {
      $module_path = \Drupal::service('extension.list.module')->getPath('oauth_login_oauth2');
      $username = $resourceOwner['email'] ?? 'User';
      $someattrs = '';
      Utilities::showAttr($resourceOwner, $someattrs, 0, '', '<tr style="text-align:center;">', "<td style='font-weight:bold;padding:2%;border:2px solid #949090; word-wrap:break-word;'>");
      $resourceOwner_encoded = json_encode($resourceOwner);
      $configFactory = \Drupal::configFactory()->getEditable('oauth_login_oauth2.settings');
      $configFactory->set('miniorange_oauth_client_attr_list_from_server', $resourceOwner_encoded)
        ->set('miniorange_oauth_client_show_attr_list_from_server', $resourceOwner_encoded)
        ->save();
      if(!empty($resourceOwner)){
        echo '<div style="font-family:Calibri;padding:0 3%;">';

        echo '<div style="display:block;text-align:center;margin-bottom:4%;">
              <img style="width:15%;"src="' . $module_path . '/includes/images/green_check.png">
              </div>';

        echo '<span style="font-size:13pt;"><b>Hello</b>, ' . $username . '</span><br><br><div style="background-color:#dff0d8;padding:1%;">Your Test Connection is successful. Now, follow the below steps to complete the last step of your configuration:</div><span style="font-size:13pt;"><br><b></b>Please select the <b>Attribute Name</b> in which you are getting <b>Email ID.</b><br><br></span><div style="background-color: #dddddd; margin-left: 2%; margin-right: 3%">';
      }else{
        Utilities::showErrorMessage(['error' => 'No Attributes received from OAuth Server']);
      }
      self::miniorangeOauthClientUpdateEmailUsernameAttribute($resourceOwner);
      echo '<br>&emsp;<i style="font-size: small"></div><br><i>Click on the <b>Done</b> button to save your changes.</i><br>';
      echo '<div style="margin:3%;display:block;text-align:center;"><input style="padding:1%;width:100px;background: #0091CD none repeat scroll 0% 0%;cursor: pointer;font-size:15px;
                            border-width: 1px;border-style: solid;border-radius: 3px;white-space: nowrap;box-sizing: border-box;border-color: #0073AA;
                            box-shadow: 0px 1px 0px rgba(120, 200, 230, 0.6) inset;color: #FFF;"type="button" value="Done" onClick="save_and_done();"></div>
                    <script>
                        function save_and_done(){
                          var email_attr = document.getElementById("mo_oauth_email_attribute").value;
                          var index = window.location.href.indexOf("?");
                          var url = window.location.href.slice(0,index).replace("mo_callback","mo_post_testconfig/?field_selected="+email_attr);
                          window.opener.location.href= url;
                          self.close();
                        }
                    </script>';
      echo '<p><b> ATTRIBUTES RECEIVED:</b></p><table style="border-collapse:collapse;border-spacing:0; display:table;width:100%; font-size:13pt;background-color:#EDEDED;">
                          <tr style="text-align:center;">
                              <td style="font-weight:bold;border:2px solid #949090;padding:2%;width: fit-content;">ATTRIBUTE NAME</td>
                              <td style="font-weight:bold;padding:2%;border:2px solid #949090; word-wrap:break-word;">ATTRIBUTE VALUE</td>
                          </tr>';
      echo $someattrs;
      echo '</table></div>'; exit();
    }

    if (!empty($email_attr)) {
      $email = $resourceOwner[$email_attr];
    }

    Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'Email Attribute: ' . ($email ?? ''));

    /*************==============Attributes not mapped check===============************/
    if (empty($email)) {
      Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'Email is empty.');
      echo '<div style="font-family:Calibri;padding:0 3%;">';
      echo '<div style="color: #a94442;background-color: #f2dede;padding: 15px;margin-bottom: 20px;text-align:center;border:1px solid #E6B3B2;font-size:18pt;"> ERROR</div>
                                <div style="color: #a94442;font-size:14pt; margin-bottom:20px;"><p><strong>Error: </strong>Email address did not receive.</p>
                                    <p>Check your <b>Attribute Mapping</b> configuration.</p>
                                    <p><strong>Possible Cause: </strong>Email Attribute field is not configured.</p>
                                </div>
                                <div style="margin:3%;display:block;text-align:center;"></div>
                                <div style="margin:3%;display:block;text-align:center;">
                                    <form action="' . $base_url . '" method ="post">
                                        <input style="padding:1%;width:100px;background: #0091CD none repeat scroll 0% 0%;cursor: pointer;font-size:15px;border-width: 1px;border-style: solid;border-radius: 3px;white-space: nowrap;box-sizing: border-box;border-color: #0073AA;box-shadow: 0px 1px 0px rgba(120, 200, 230, 0.6) inset;color: #FFF;"type="submit" value="Done">
                                    </form>
                                </div>';exit;
    }
    $account = '';
    if (!empty($email)) {
      $account = user_load_by_mail($email);
    }
    if (!isset($account->uid)) {
      Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'User does not exists.');
      echo '<div style="font-family:Calibri;padding:0 3%;">';
      echo '<div style="color: #a94442;background-color: #f2dede;padding: 15px;margin-bottom: 20px;text-align:center;border:1px solid #E6B3B2;font-size:18pt;"> ERROR</div><div style="color: #a94442;font-size:14pt; margin-bottom:20px;"><p><strong>Error: </strong>User Not Found in Drupal.</p><p>This version of the module only allows logging in existing Drupal users.<br><br>To automatically create new users, please upgrade to the <a href="https://plugins.miniorange.com/drupal-sso-oauth-openid-single-sign-on#features" target="_blank"> Standard, Premium, or Enterprise </a> version.</p></div><div style="margin:3%;display:block;text-align:center;"></div><div style="margin:3%;display:block;text-align:center;"><form action="' . $base_url . '" method ="post"><input style="padding:1%;width:100px;background: #0091CD none repeat scroll 0% 0%;cursor: pointer;font-size:15px;border-width: 1px;border-style: solid;border-radius: 3px;white-space: nowrap;box-sizing: border-box;border-color: #0073AA;box-shadow: 0px 1px 0px rgba(120, 200, 230, 0.6) inset;color: #FFF;"type="submit" value="Done"></form></div>';exit;
    }
    $user = User::load($account->id());
    Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'SSO user ID: ' . $account->id());
    user_login_finalize($user);
    $redirectURL = $state['destination'] ?? $base_url;
    \Drupal::service('page_cache_kill_switch')->trigger();
    return new RedirectResponse($redirectURL);
  }

  /**
   * Flattening nested user profile attributes recieved from OAuth Provider.
   */
  public static function flattenArray($array, $prefix = '') {
    $result = [];
    foreach ($array as $key => $value) {
      $newKey = $prefix . $key;
      if (is_array($value)) {
        $result = array_merge($result, self::flattenArray($value, $newKey . '>'));
      }else {
        $result[$newKey] = $value;
      }
    }
    return $result;
  }

  /**
   * Handling Test Configuration Flow.
   */
  public function testMoConfig() {
    return AuthorizationEndpoint::mo_oauth_client_initiateLogin(true);
  }

  /**
   * Redirects to selected app configurations page.
   *
   * @return Symfony\Component\HttpFoundation\RedirectResponse
   *   Return redirectresponse object.
   */
  public function appConfiguration($name) {
    $configFactory = \Drupal::configFactory()->getEditable('oauth_login_oauth2.settings');
    $configFactory->set('miniorange_oauth_login_config_status', 'callback')
                  ->set('miniorange_oauth_login_config_application', $name)
                  ->save();
    $path = Url::fromRoute('oauth_login_oauth2.config_clc',['app_name' => $name])->toString();
    return new RedirectResponse($path);
  }

    /**
     * Initiates OAuth SSO.
     *
     * @return TrustedRedirectResponse | RedirectResponse
     *   Return redirectresponse or response object.
     * @throws RandomException
     */
  public function miniorange_oauth_client_mologin() {
    $enable_login = \Drupal::config('oauth_login_oauth2.settings')->get('miniorange_oauth_enable_login_with_oauth');
    if ($enable_login) {
      Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'Login using SSO Enabled.');
      return AuthorizationEndpoint::mo_oauth_client_initiateLogin();
    }else{
      Utilities::addLogger(basename(__FILE__), __FUNCTION__, __LINE__, 'Login using SSO Disabled.');
      \Drupal::messenger()->addMessage(t('Please enable ').'<b>'.t('Login with OAuth').'</b> '.t('to initiate the SSO.'), 'error');
      return new RedirectResponse(Url::fromRoute('user.login')->toString());
    }
  }

  /**
   * Updates email and username attribute.
   *
   * @return Symfony\Component\HttpFoundation\Response
   *   Returns response object.
  */
  public function miniorangeOauthClientUpdateEmailUsernameAttribute($data) {
    $options = '';
    $selected_flag = 0;
    if (isset($data) && !empty($data)) {
      foreach ($data as $key => $value) {
        if ($selected_flag == 0 && ($key == 'email' || $key == 'email>0')) {
          $options = $options . '<option value="email" selected> email </option>';
          $selected_flag = 1;
        }elseif ($selected_flag == 0 && $key == 'mail') {
          $options = $options . '<option value="mail" selected> mail </option>';
          $selected_flag = 1;
        }
        elseif ($selected_flag == 0 && ($key == 'emails' || $key == 'emails>0')) {
          $options = $options . '<option value="emails" selected> emails </option>';
          $selected_flag = 1;
        }
        else {
          $options = $options . '<option value="' . $key . '"> ' . $key . ' </option>';
        }
      }
    }

    $html_string = '<p style="display: inline-block;">&emsp;<b> Email Attribute </b></p> &nbsp;&nbsp;&nbsp; <select id="mo_oauth_email_attribute" style="height: 32px;">' . $options . '</select>
                          &nbsp;&nbsp;&nbsp; <input style="display: none;" id="miniorange_oauth_client_other_field_for_email" placeholder="Enter Email Attribute">';
    echo $html_string . '';
  }

  /**
   * Saves email attr selected after test config.
   *
   * @return Symfony\Component\HttpFoundation\Response
   *   Returns response object
   */
  public function mo_post_testconfig() {
    $email_attr = Html::escape(\Drupal::request()->query->get('field_selected'));
    $config = \Drupal::config('oauth_login_oauth2.settings');
    $app_link = $config->get('miniorange_auth_client_display_link');
    \Drupal::configFactory()->getEditable('oauth_login_oauth2.settings')->set('miniorange_oauth_client_email_attr_val', $email_attr)->save();
    \Drupal::messenger()->addMessage(t('Configurations saved successfully. Please go to your Drupal site’s login page where you will find the <b>@link</b> link.', ['@link' => $app_link,]));
    return new RedirectResponse(Url::fromRoute('oauth_login_oauth2.config_clc')->toString());
  }

  /**
   * Displays add new provider advertise.
   *
   * @return Drupal\Core\Ajax\AjaxResponse
   *   Returns ajaxresponse object.
   */
  public function addNewProvider() {
    $response = new AjaxResponse();
    $provider_info['add_new_provider_info'] = [
      '#type' => 'item',
      '#markup' => $this->t('<p>You can configure only 1 application in free version of the module. Multiple OAuth/OpenID Providers are supported in <a href="licensing">ENTERPRISE</a> version of module</p>'),
    ];
    $ajax_form = new OpenModalDialogCommand('Add New OAuth/OpenID Provider', $provider_info, ['width' => '70%']);
    $response->addCommand($ajax_form);
    return $response;
  }

}
