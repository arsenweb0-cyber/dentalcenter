
var map;
var bounds;


$(document).ready(function() {

    
var colimita= new google.maps.MarkerImage("img/logo_mapa.png");
var marker = new google.maps.Marker({
  position: new google.maps.LatLng(19.4697619,-99.2548979),
  icon: colimita,
  map: map
});

  
  var myOptions = {
      zoom: 13,
      center: new google.maps.LatLng(19.4697619,-99.2548979),
      mapTypeId: google.maps.MapTypeId.ROADMAP,
      mapTypeControl: false,
      mapTypeControlOptions: {
          style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
          position: google.maps.ControlPosition.BOTTOM_CENTER
      },
      panControl: false,
      panControlOptions: {
          position: google.maps.ControlPosition.TOP_RIGHT
      },
      zoomControl: true,
      zoomControlOptions: {
          style: google.maps.ZoomControlStyle.LARGE,
          position: google.maps.ControlPosition.LEFT_CENTER
      },
      scaleControl: false,
      scaleControlOptions: {
          position: google.maps.ControlPosition.TOP_LEFT
      },
      streetViewControl: true,
      streetViewControlOptions: {
          position: google.maps.ControlPosition.LEFT_CENTER
      }
  }

  map = new google.maps.Map(document.getElementById("map_canvas"), myOptions); 
  marker.setMap(map);
  bounds = new google.maps.LatLngBounds();                         
 
  /*var senicStyles = [
    { stylers: [ { saturation: -10 },{ "invert_lightness": false } ] },
    { featureType: "landscape.man_made", stylers: [ { lightness: 80 } ] },
    { featureType: "landscape.natural", stylers: [ { visibility: "on" }, { gamma: 1 }, { lightness: 20 } ] },
    { featureType: "poi", stylers: [ { lightness: 11 }, { visibility: "off" } ] },
    { featureType: "road", elementType: "labels", stylers: [ { lightness: 10 }, { gamma: 3.3 } ] },
    { featureType: "road.highway", elementType: "geometry", stylers: [ { hue: "#ff9c32" }, { saturation: 0 } ] },
    { featureType: "road.arterial", elementType: "geometry", stylers: [ { visibility: "simplified" }, { saturation: 0 }, { hue: "#ff9c32" } ] },
    { featureType: "road.local", elementType: "geometry", stylers: [ { lightness: 50 }, { saturation: 0 }, { hue: "#e7e1ae" } ] },
    { featureType: "water", stylers: [ { saturation: 10 }, { hue: "#aed8e7" } ] }

  ];

  map.setOptions({styles: senicStyles});*/
  

});

