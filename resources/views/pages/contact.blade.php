<x-app-layout>
    <div class="hero page-inner overlay">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-9 text-center mt-5">
                    <h1 class="heading" data-aos="fade-up">Contact Us</h1>
                    <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                        <ol class="breadcrumb text-center justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active text-white-50" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    

@include('ui.complain')
</x-app-layout>

<script>
function sendToWhatsApp(e) {
    e.preventDefault();

    const phone = document.getElementById('phone').value.trim();
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value.trim();

    if (!phone || !subject || !message) {
        alert("Please fill in all required fields.");
        return;
    }

    // Your WhatsApp number (receiver)
    const whatsappNumber = "233247836454"; // NO + sign

    const text = `
Hello VjayDataPlus 👋

Phone: ${phone}
Subject: ${subject}

${message}
    `;

    const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(text)}`;

    window.open(whatsappURL, "_blank");
}
</script>
