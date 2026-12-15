<?php
$rooms = [
 ['Single Room','₹800 / night','Comfortable stay for one guest','https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80'],
 ['Double Room','₹1,500 / night','A relaxing room for two guests','https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80'],
 ['Family Room','₹2,200 / night','Extra space for a comfortable family stay','https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80']
];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Guest House | Welcome</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php">Guest<span>House Created By:-Yuvraj Singh Chawda</span></a><nav><a class="active" href="index.php">Home</a><a href="rooms.php">Rooms</a><a href="booking.php">Book Now</a><a href="contact.php">Contact</a><a href="admin.php">Dashboard</a></nav></header>
<main><section class="hero"><div class="hero-content"><p class="eyebrow">A comfortable place to stay</p><h1>Feel at home, <span>wherever you travel.</span></h1><p>Simple booking, welcoming rooms and a peaceful stay at an affordable price.</p><a class="btn" href="rooms.php">Explore Rooms</a><p style="margin-top:18px;font-size:13px;letter-spacing:1px;">Created by <strong>YUVRAJ SINGH CHAWDA</strong> | 0827RL241072</p></div></section>
<section class="section intro"><p class="eyebrow">WELCOME</p><h2>Your stay, made simple.</h2><p class="muted">Our guest house offers clean, comfortable rooms for solo travellers, couples and families. Choose a room and send your booking request in just a few steps.</p></section>
<section class="section"><div class="section-heading"><div><p class="eyebrow">STAY WITH US</p><h2>Popular rooms</h2></div><a class="text-link" href="rooms.php">View all rooms →</a></div><div class="room-grid"><?php foreach($rooms as $room): ?><article class="room-card"><img src="<?= htmlspecialchars($room[3]) ?>" alt="<?= htmlspecialchars($room[0]) ?>"><div class="room-info"><h3><?= htmlspecialchars($room[0]) ?></h3><p><?= htmlspecialchars($room[2]) ?></p><strong><?= htmlspecialchars($room[1]) ?></strong><a class="btn btn-small" href="booking.php?room=<?= urlencode($room[0]) ?>">Book this room</a></div></article><?php endforeach; ?></div></section>
<section class="cta"><h2>Planning your next stay?</h2><p>Check room options and send us your booking request.</p><a class="btn btn-light" href="booking.php">Book a room</a></section></main>
<footer><span>© <?= date('Y') ?> Online Guest House Booking</span><span>Comfort • Care • Convenience</span></footer></body></html>
