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

    <div class="section">
        <div class="container">
            <div class="row">
                <!-- Contact Info -->
                <div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-info">
                        <div class="open-hours mt-4">
                            <i class="icon-clock-o"></i>
                            <h4 class="mb-2">Open Hours:</h4>
                            <p>Monday - Sunday<br>24/7</p>
                        </div>
                        <div class="phone mt-4">
                            <i class="icon-phone"></i>
                            <h4 class="mb-2">Call:</h4>
                            <p>+1 1234 55488 55</p>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Form -->
                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                    <form onsubmit="sendToWhatsApp(event)">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <input
                                    type="tel"
                                    id="phone"
                                    class="form-control"
                                    placeholder="Your Phone Number"
                                    required
                                />
                            </div>
                            <div class="col-12 mb-3">
                                <select id="subject" class="form-control" required>
                                    <option value="" disabled selected>Select a subject</option>
                                    <option value="I haven't received my data">I haven't received my data</option>
                                    <option value="Make a complaint">Make a complaint</option>
                                    <option value="Support">Support</option>
                                    <option value="Payment issue">Payment issue</option>
                                    <option value="Agent inquiry">Agent inquiry</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <textarea
                                    id="message"
                                    class="form-control"
                                    rows="7"
                                    placeholder="Message"
                                    required
                                ></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="fab fa-whatsapp me-2"></i> Send via WhatsApp
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
