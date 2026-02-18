<section class="howto-section">
    <h2 class="howto-title">How to Buy a Data Bundle</h2>
    <p class="howto-subtitle">Follow these simple steps to purchase affordable bundles instantly.</p>

    <div class="howto-grid">
        <div class="howto-card animate-left">
            <div class="howto-icon">
                <i class="fas fa-list"></i>
            </div>
            <h3>Select Category</h3>
            <p>Choose your preferred network such as MTN, Telecel or AirtelTigo.</p>
        </div>

        <div class="howto-card animate-bottom">
            <div class="howto-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h3>Choose Bundle</h3>
            <p>Pick the perfect data bundle from the available options.</p>
        </div>

        <div class="howto-card animate-right">
            <div class="howto-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h3>Make Payment</h3>
            <p>Pay securely using Wallet, Paystack or Mobile Money.</p>
        </div>

        <div class="howto-card animate-fade">
            <div class="howto-icon">
                <i class="fas fa-circle-check"></i>
            </div>
            <h3>Instant Delivery</h3>
            <p>Your bundle is delivered instantly with real-time confirmation.</p>
        </div>
    </div>
</section>

<style>
.howto-section {
    width: 100%;
    padding: 90px 20px;
    background: #fafafa;
    text-align: center;
}

.howto-title {
    font-size: 32px;
    font-weight: 800;
    color: #000;
    margin-bottom: 10px;
}

.howto-subtitle {
    max-width: 600px;
    margin: 10px auto 60px;
    color: #666;
    font-size: 15px;
}

.howto-grid {
    width: 90%;
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 32px;
}

/* NEW CARD DESIGN */
.howto-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 40px 22px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    border: 1px solid #eaeaea;
    opacity: 0;
    transform: translateY(40px);
    transition: all .8s cubic-bezier(.25,.8,.25,1);
}

.howto-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.howto-icon {
    width: 75px;
    height: 75px;
    background: linear-gradient(135deg, #213987 0%, #04fff2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: transform 0.3s ease;
}

.howto-card:hover .howto-icon {
    transform: scale(1.1) rotate(5deg);
}

.howto-icon i {
    font-size: 28px;
    color: #000;
}

.howto-card h3 {
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #000;
}

.howto-card p {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
}

/* =====================================
   ANIMATION STATES
===================================== */

.show {
    opacity: 1 !important;
    transform: translateY(0) translateX(0) !important;
}

/* Slide from left */
.animate-left {
    transform: translateX(-80px);
}

/* Slide from right */
.animate-right {
    transform: translateX(80px);
}

/* Slide from bottom */
.animate-bottom {
    transform: translateY(80px);
}

/* Fade */
.animate-fade {
    opacity: 0;
}

/* =====================================
   RESPONSIVE
===================================== */

/* Desktop/Tablet - 4 columns */
@media (min-width: 1025px) {
    .howto-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 32px;
    }
}

/* Tablet - 2 columns */
@media (min-width: 769px) and (max-width: 1024px) {
    .howto-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
}

/* All Mobile Devices - 2 columns */
@media (max-width: 768px) {
    .howto-section {
        padding: 60px 15px;
    }

    .howto-title {
        font-size: 28px;
    }

    .howto-subtitle {
        font-size: 14px;
        margin-bottom: 40px;
    }

    .howto-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        width: 92%;
    }

    .howto-card {
        padding: 25px 15px;
    }

    .howto-icon {
        width: 60px;
        height: 60px;
        margin-bottom: 15px;
    }

    .howto-icon i {
        font-size: 24px;
    }

    .howto-card h3 {
        font-size: 16px;
        margin-bottom: 8px;
    }

    .howto-card p {
        font-size: 13px;
    }
}

/* Very Small Screens - Still 2 columns but optimized */
@media (max-width: 400px) {
    .howto-title {
        font-size: 24px;
    }

    .howto-subtitle {
        font-size: 13px;
    }

    .howto-grid {
        gap: 15px;
    }

    .howto-card {
        padding: 20px 12px;
    }

    .howto-icon {
        width: 55px;
        height: 55px;
    }

    .howto-icon i {
        font-size: 22px;
    }

    .howto-card h3 {
        font-size: 15px;
    }

    .howto-card p {
        font-size: 12px;
    }
}
</style>

<script>
// Animation on scroll
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.howto-card');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('show');
                }, index * 150); // Stagger animation
            }
        });
    }, {
        threshold: 0.1
    });

    cards.forEach(card => {
        observer.observe(card);
    });
});
</script>
