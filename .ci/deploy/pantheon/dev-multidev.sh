#!/bin/bash
set -eo pipefail
 
# Authenticate with Terminus
terminus -n auth:login --machine-token="$TERMINUS_TOKEN"
 
# Decide whether to deploy to multidev or dev
if [[ $CI_BRANCH != $DEFAULT_BRANCH ]]; then
  terminus -n build:env:create "$TERMINUS_SITE.dev" "$TERMINUS_ENV" --pr-id="$PR_NUMBER" --yes
else
  terminus -n build:env:push "$TERMINUS_SITE.dev" --yes
fi
 
# Run Drupal deployment tasks
terminus -n drush "$TERMINUS_SITE.$TERMINUS_ENV" -- deploy
 
# Clear caches
terminus -n env:clear-cache "$TERMINUS_SITE.$TERMINUS_ENV"
 
# Sync GitHub token if needed for the environment
terminus -n secrets:set "$TERMINUS_SITE.$TERMINUS_ENV" token "$GH_TOKEN" --file='.build-secrets/tokens.json' --clear --skip-if-empty
 
# Clean up multidevs for closed PRs
terminus -n build:env:delete:pr "$TERMINUS_SITE" --yes
