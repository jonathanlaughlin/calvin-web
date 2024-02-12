// photo gallery
(function ($, Drupal) {
  function runPhotoGallery(){
    var elements = document.getElementsByClassName('gallery-container__items');
    for (let item of elements) {
      lightGallery(item, {
        autoplayFirstVideo: false,
        pager: false,
        plugins: [
          lgThumbnail,
        ],
        allowMediaOverlap: true,
        toggleThumb: false,
        mobileSettings: {
          download: false,
          rotate: false,
        },
      })
    }
  }
  runPhotoGallery();
})(jQuery, Drupal);
