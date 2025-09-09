<?php
require_once '../includes/db_connect.php';

try {
    // Create the v_booking_details view
    $sql = "
    CREATE OR REPLACE VIEW v_booking_details AS
    SELECT 
        b.id,
        b.booking_reference,
        b.user_id,
        b.expedition_id,
        b.tour_guide_id,
        b.tour_date,
        b.person1_name,
        b.person2_name,
        b.person3_name,
        b.contact_email,
        b.contact_phone,
        b.payment_proof,
        b.total_amount,
        b.booking_status,
        b.special_requests,
        b.created_at,
        b.updated_at,
        -- Customer information
        u.fullname as customer_name,
        u.email as customer_email,
        -- Expedition information
        ce.name as expedition_title,
        ce.price as expedition_price,
        -- Tour guide information
        tg.fullname as tour_guide_name,
        tgu.fullname as tour_guide_fullname
    FROM bookings b
    LEFT JOIN users u ON b.user_id = u.id
    LEFT JOIN cave_explorations ce ON b.expedition_id = ce.id
    LEFT JOIN tour_guides tg ON b.tour_guide_id = tg.id
    LEFT JOIN users tgu ON tg.user_id = tgu.id
    ";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✓ v_booking_details view created successfully!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error creating view: " . $e->getMessage() . "</p>";
}
?>