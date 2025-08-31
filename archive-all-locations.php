<?php get_header(); ?>
<!-- LOCATION SEC -->

<?php
$all_locations = [];
$i = 1;
while (have_posts()) {
  the_post();
  $all_locations[] = [
    'id' => 'location-' . $i, 
    'title' => get_the_title(),
    'latitude' => get_post_meta(get_the_ID(), '_location_lati', true),
    'longitude' =>get_post_meta(get_the_ID(), '_location_langi', true),
    'city' => get_post_meta(get_the_ID(), '_location_city', true),
    'location_link' => get_the_permalink(),
    'telephone' => get_post_meta(get_the_ID(), '_location_phone', true),
    'address' => get_post_meta(get_the_ID(), '_location_adress', true),
    'image' => wp_get_attachment_url( get_post_thumbnail_id(), 'thumbnail'),
    'icon_address' => '<svg enable-background="new 0 0 28 28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg" class="mr-2" data-v-b3ec0782=""><path clip-rule="evenodd" d="m441.5 5c7.7 0 14 6.3 14 14s-6.3 14-14 14-14-6.3-14-14 6.3-14 14-14zm4 7h-8c-.6 0-1 .4-1 1v12c0 .6.4 1 1 1h8c.6 0 1-.4 1-1v-12c0-.6-.4-1-1-1zm-7 1c0 .6.4 1 1 1h4c.6 0 1-.4 1-1h1v12h-8v-12z" fill-rule="evenodd" transform="translate(-427.498291 -5)" data-v-b3ec0782=""></path></svg>',
    'icon_tel' => '<svg class="mr-2" width="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg" data-v-b3ec0782=""><path class="fill-current" d="M14 0c7.732 0 14 6.268 14 14s-6.268 14-14 14S0 21.732 0 14 6.268 0 14 0zm1.55 8.157a.52.52 0 00-.745 0 .55.55 0 000 .76l3.518 3.596a827.382 827.382 0 00-6.434-.033c-1.1 0-1.988.348-2.643 1.036-1.063 1.116-1.118 2.744-1.12 3.048v2.899A.53.53 0 008.65 20a.53.53 0 00.525-.537v-2.877c0-.143.02-1.485.826-2.324.452-.47 1.085-.708 1.887-.708 2.209 0 4.908.02 6.455.033l-3.49 3.571a.543.543 0 000 .76.517.517 0 00.742 0l4.372-4.474.004-.002c.003-.003.003-.006.007-.009a.54.54 0 00.056-.072c.007-.007.01-.016.014-.023a.485.485 0 00.035-.069l.01-.033.021-.066c.004-.018.004-.036.004-.053.003-.017.007-.033.007-.05a.383.383 0 00-.007-.068c0-.014 0-.029-.004-.042l-.01-.034a.417.417 0 00-.018-.067c-.003-.002-.003-.003-.003-.005a.7.7 0 00-.046-.087l-.014-.018c-.017-.022-.031-.043-.052-.062v-.002z" fill-rule="evenodd" data-v-b3ec0782=""></path></svg>',
  ];
  $i++;
}

?>


<section class="location-sec">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-6 locationWrap">
        <div class="locationResult text-right">
          <?php $count_posts = wp_count_posts('all-locations')->publish ?>
          <p>Showing: <strong> <?php echo $count_posts; ?> results</strong> </p>
        </div>
        <div class="locationHeading">
          <h1 class="mb-2">Locations</h1>
          <p>We can  serve clients in all 50 states, and if we do not have a convenient office near your location, we leverage technology to provide an excellent client experience.</p>
        </div>
        <div id="location_listing"></div>
      </div>
      <div class="col-md-6 pr-0 map-show-on-mobile">
        <div id="map"></div>
        <div class="map-sec">

          <script src="https://maps.google.com/maps/api/js?key=AIzaSyB-uaJorMoiJP-ahplH-Sas695QhMTUKh4" type="text/javascript"></script>
        </div>
      </div>
    </div>
  </div>
</section>



<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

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

<?php get_template_part( 'paritals/calendly_widgets'); ?>
<?php get_footer(); ?>