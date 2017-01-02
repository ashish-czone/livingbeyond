/**
 * Created by admin1 on 2/1/17.
 */
$(document).ready(function() {
    $('#ticketList').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax": "../server_side/scripts/server_processing.php"
    } );
} );