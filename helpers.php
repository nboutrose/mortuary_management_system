<?php
// helpers.php – common helper functions for MMS

function generate_rfid_tag_from_id($id) {
    return 'MMS-' . str_pad($id, 6, '0', STR_PAD_LEFT);
}
?>
