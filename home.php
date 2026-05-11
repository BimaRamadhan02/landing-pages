<?php $menu = $data['menu'] ?? []; ?> <section class="hero">
    <div class="overlay"></div> <div class="hero-content">
        <h1>Coffee Shop</h1> <p>Ngopi santai, suasana nyaman</p> <div class="hero-btn">
            <a href="#menu" class="btn-secondary">View Menu</a> </div>
    </div>
</section>

<section class="about">
    <h2>Our Story</h2> <p>Kami menyajikan kopi berkualitas dari biji pilihan terbaik dengan teknik brewing yang presisi.</p> </section>

<section class="menu" id="menu">
    <h2>Daftar Menu Kami</h2>
    <div class="grid"> <?php foreach($menu as $m): ?>
        <div class="card">
            <div class="card-img">
                <img src="assets/images/<?= $m['gambar']; ?>" alt="<?= $m['nama']; ?>">
            </div>
            <div class="card-body">
                <h3><?= $m['nama']; ?></h3> <p><?= $m['harga']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="booking" id="booking">
    <div class="booking-container">
        <div class="booking-text">
            <h2>Reserve Your Table</h2>
            <p>Nikmati pengalaman ngopi terbaik bersama kami. Booking sekarang!</p> </div>
        <form class="booking-form">
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="email" placeholder="Email" required>
            <input type="date" required>
            <input type="time" required>
            <input type="number" placeholder="Jumlah Orang" required>
            <button type="submit">Book Now</button>
        </form>
    </div>
</section>