     <!-- WhatsApp Floating Button -->
<a
    href="{{ route('contact') }}"
    target="_blank"
    rel="noopener"
    class="whatsapp-float"
    aria-label="Chat with us on WhatsApp">
    <i class="fa-regular fa-comment-dots"></i>
</a>




<style>
/* WhatsApp Floating Button */
.whatsapp-float {
    position: fixed;
    bottom: 90px; /* aligns nicely with back-to-top buttons */
    right: 24px;
    width: 56px;
    height: 56px;
    background-color: #000000;
    color: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
    z-index: 1050; /* above most Bootstrap elements */
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none;
}

.whatsapp-float:hover {
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.3);
}

</style>
