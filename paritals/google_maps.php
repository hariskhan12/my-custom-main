<script type="text/javascript">
$ = jQuery;

var map = new google.maps.Map(document.getElementById('map'), {

zoom: 10,
center: new google.maps.LatLng(42, -87.7),
mapTypeId: google.maps.MapTypeId.ROADMAP,
// gestureHandling: "none",
styles: [{
    "featureType": "administrative",
    "elementType": "labels.text.fill",
    "stylers": [{
      "color": "#444444"
    }]
  },
  {
    "featureType": "landscape",
    "elementType": "all",
    "stylers": [{
      "color": "#F2F2F2"
    }]
  },
  {
    "featureType": "poi",
    "elementType": "all",
    "stylers": [{
      "visibility": "off"
    }]
  },
  {
    "featureType": "road",
    "elementType": "all",
    "stylers": [{
        "saturation": -100
      },
      {
        "lightness": 45
      }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "all",
    "stylers": [{
      "visibility": "simplified"
    }]
  },
  {
    "featureType": "road.arterial",
    "elementType": "labels.icon",
    "stylers": [{
      "visibility": "off"
    }]
  },
  {
    "featureType": "transit",
    "elementType": "all",
    "stylers": [{
      "visibility": "off"
    }]
  },
  {
    "featureType": "water",
    "elementType": "all",
    "stylers": [{
        "color": "#46BCEC"
      },
      {
        "visibility": "on"
      }
    ]
  }
]

});

  var locations = <?php echo wp_json_encode($all_locations); ?>;
  var infowindow = new google.maps.InfoWindow();

  var marker = [];
  var htmlMarkup = '';
  $.each( locations, function(i, location) {
  let addressSplit =  location.address.split(";")
    let newAddress = ''
  $.each(addressSplit, function(i, line){
    newAddress +=  line + '<br/>';
  })

    htmlMarkup += '<div id="' + location.id + '" class="blogCustom listing">';

    if ( location.image ) {
      htmlMarkup += '<a href="' + location.location_link + '"><div class="LocationArtical"><div class="locationImg"><img src="' + location.image + '" alt=""></div>';
    }

    htmlMarkup += ' <object><a href="' + location.location_link + '"><div class="ArticalTxtLeft"><h5>' + location.title + '</h5><p>' + newAddress + '</p></div></a></object>';
    htmlMarkup += '<div class="LocationAddress ml-5">';
    if ( location.telephone ){
    htmlMarkup += '<object><a href="tel:' + location.telephone + '">'  + location.icon_address + '<span>' + location.telephone +'</span></a></object>';
  }
    htmlMarkup += '<object><a href="https://www.google.com/maps?saddr=My+Location&daddr=' + location.latitude +',' + location.longitude  +'" class="" target="_blank">' + location.icon_tel + '<span>Get Directions</span></a></object>';
    htmlMarkup += '<object><a href="' + location.location_link + '" class="visitBtn">Visit this office</a></object>';
    htmlMarkup += '</div>';
    htmlMarkup += '</div></div></a>';



    marker = new google.maps.Marker({
      position: new google.maps.LatLng(location.latitude, location.longitude),
      icon: '<?php echo get_template_directory_uri(); ?>/img/map-marker.png',
      map: map
    });

    google.maps.event.addListener(marker, 'click', (function(marker, i) {
      return function() {
        map.setCenter(marker.getPosition());
        // infowindow.setContent(location.title);
        // infowindow.open(map, marker);

        $('#location_listing div').removeClass('active')
        $('#' + location.id ).addClass('active');
      }
    })(marker, i));

  });

 
$('#location_listing').html(htmlMarkup);
  
</script>