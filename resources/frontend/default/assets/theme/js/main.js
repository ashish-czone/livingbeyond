//require('./jquery.form');

require('./custom');
require('./slick.min');

// Placeholdem = require('./placeholdem.min');
//require("imports?window=>{}!hammer")
//require("./rs-plugin/js/jquery.themepunch.plugins.min?window=>global!hammer")


require('./rs-plugin/js/jquery.themepunch.plugins.min');

require('./rs-plugin/js/jquery.themepunch.revolution');

//require('./waypoints.min');
//require('./scripts');
// require('imports-loader?this=>window!./rs-plugin/js/jquery.themepunch.revolution.min');
// require('imports-loader?this=>window!./waypoints.min');
require('imports-loader?$=jquery!./scripts');


/*

    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/placeholdem.min.js"></script>
    <script src="assets/js/rs-plugin/js/jquery.themepunch.plugins.min.js"></script>
    <script src="assets/js/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/scripts.js"></script>*/

require('./mixins/mixins');