<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="py-5 mt-5 text-center">
    <div class="container">

        <h2 class="mb-5">CONTACT</h2>

        <div class="d-flex flex-column align-items-center gap-4">

            <!-- WhatsApp -->
            <a href="https://wa.me/6281394712689" target="_blank" rel="noopener noreferrer" class="contact-btn whatsapp-btn">
                <img src="<?= base_url('assets/img/whatsap-ico.png') ?>" alt="WhatsApp">
                <span>Chat Wit Us</span>
            </a>

            <!-- Instagram -->
            <a href="https://instagram.com/streetculture.sb" target="_blank" rel="noopener noreferrer" class="contact-btn instagram-btn">
                <img src="<?= base_url('assets/img/instagram-ico.png') ?>" alt="Instagram">
                <span>Instagram</span>
            </a>

        </div>

    </div>
</section>

<style>
    .contact-btn {
        width: 320px;
        height: 60px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        text-decoration: none;
        font-weight: 600;
        font-size: 18px;
        color: #fff;
        transition: 0.3s ease;
    }

    .contact-btn img {
        width: 32px;
    }

    .whatsapp-btn {
        background: #52b83a;
    }

    .whatsapp-btn:hover {
        background: #3fa52c;
        transform: scale(1.05);
    }

    .instagram-btn {
        background: linear-gradient(45deg, #f58529, #dd2a7b, #8134af, #515bd4);
    }

    .instagram-btn:hover {
        transform: scale(1.05);
    }
</style>

<?= $this->endSection() ?>