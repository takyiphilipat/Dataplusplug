
<!-- ===== AGENT MODAL ===== -->
<dialog id="agentModal" class="am-backdrop hidden">
  <div class="am-box">

    <!-- Close X -->

    <form method="dialog">
      <button class="am-close" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </form>
   <!-- #region
   document.getElementById('agentModal').close()

-->
    <!-- Header -->
    <div class="am-header">
      <div class="am-badge">EXCLUSIVE</div>
      <div class="am-icon-ring">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
          <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
        </svg>
      </div>
      <h2 class="am-title">Become an Agent</h2>
      <p class="am-subtitle">Join our growing network of trusted agents and unlock exclusive earning opportunities.</p>
    </div>

    <!-- Benefits -->
    <div class="am-benefits">
      <div class="am-benefit">
        <div class="am-benefit-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="am-benefit-text">
          <strong>Earn Commissions</strong>
          <span>Get paid on every successful transaction you facilitate.</span>
        </div>
      </div>
      <div class="am-benefit">
        <div class="am-benefit-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="am-benefit-text">
          <strong>Priority Support</strong>
          <span>Dedicated assistance whenever you need help.</span>
        </div>
      </div>
      <div class="am-benefit">
        <div class="am-benefit-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="am-benefit-text">
          <strong>Powerful Tools</strong>
          <span>Access resources and dashboards to manage orders faster.</span>
        </div>
      </div>
      <div class="am-benefit">
        <div class="am-benefit-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="am-benefit-text">
          <strong>Grow Your Network</strong>
          <span>Expand your business and build lasting partnerships.</span>
        </div>
      </div>
      <div class="am-benefit">
        <div class="am-benefit-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="am-benefit-text">
          <strong>Early Access Perks</strong>
          <span>Be first to enjoy promotions and special offers.</span>
        </div>
      </div>
    </div>

    <!-- Terms notice -->
    <p class="am-terms-notice">
      By proceeding, you agree to our
      <button class="am-terms-link" onclick="openTermsModal()">Terms & Conditions</button>.
    </p>

    <!-- Actions -->
     <!-- Actions -->
    <form method="dialog" class="am-actions">
      <button class="am-btn-close">Close</button>
      <a href="{{ route('register') }}" class="am-btn-proceed">
        Proceed &rarr;
      </a>
    </form>

  </div>
</dialog>








<!-- ===== TERMS & CONDITIONS MODAL ===== -->
<dialog id="termsModal" class="am-backdrop hidden">
  <div class="am-box am-box--terms">

   <form method="dialog">
      <button class="am-close" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </form>

    <div class="am-header">
      <div class="am-icon-ring am-icon-ring--sm">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <h2 class="am-title am-title--sm">Terms & Conditions</h2>
    </div>

    <div class="am-terms-body">
      <h4>1. Agent Eligibility</h4>
      <p>To become an agent, you must be at least 18 years old and provide accurate personal and business information during registration.</p>

      <h4>2. Commission Structure</h4>
      <p>Agents earn commissions based on the volume and type of transactions facilitated. Commission rates are subject to change with 30 days' notice.</p>

      <h4>3. Code of Conduct</h4>
      <p>Agents must maintain professional standards, act honestly with clients, and uphold the reputation of our platform at all times.</p>

      <h4>4. Data & Privacy</h4>
      <p>Personal data collected during registration is processed in accordance with our Privacy Policy and applicable data protection laws.</p>

      <h4>5. Termination</h4>
      <p>We reserve the right to suspend or terminate agent accounts that violate these terms or engage in fraudulent activity.</p>

      <h4>6. Governing Law</h4>
      <p>These terms are governed by applicable local law. Any disputes shall be resolved through arbitration before litigation.</p>
    </div>

    <form method="dialog" class="am-actions">
      <button class="am-btn-proceed" style="width:100%;">Got it — Close</button>
    </form>

  </div>
</dialog>

<dialog id="serviceModal" class="am-backdrop hidden">
  <div class="am-box am-box--terms">

   <form method="dialog">
      <button class="am-close" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </form>

    <div class="am-header">
      <div class="am-icon-ring am-icon-ring--sm">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <h2 class="am-title am-title--sm">Terms of Service</h2>
    </div>

    <div class="am-terms-body">

          <ol>
            <li>By placing an order with our website, you acknowledge that you have read and agree to these Terms of Service.</li>
            <li>We reserve the right to change these Terms of Service without notice. Please regularly check this page for updates.</li>
            <li>You agree to use our website in compliance with the qualifications and agreements outlined in sections 7 and 8 of these Terms of Service.</li>
            <li>Our rates are subject to change at any time in accordance with our Telcos Policy or Supplier Agreement. We will notify you of any rate changes through our website or other means.</li>
            <li>We strive to deliver services promptly, but delivery times are estimates only and not guaranteed. Estimated delivery times are 0–24 hours. After 24 hours, you may be eligible for a refund, excluding cases of network difficulties.</li>
            <li>Refunds will not be issued for orders that do not meet our qualification requirements.</li>
            <li>To avoid issues, please:
              <ol type="i">
                <li>Place orders for services in the correct category (e.g., MTN in the MTN column, not in Airtel/Tigo column, and vice versa).</li>
                <li>Ensure the phone number is correct and complete.</li>
              </ol>
            </li>
            <li>Meet the 3 core qualifications for Afa minutes orders as outlined on our WhatsApp page before placing; otherwise, refunds for unqualified orders will be handled on merit.</li>
          </ol>
          <p class="mb-0"><em>Best Regards,<br/>Team VJAYDATA PLUS.</em></p>
        </div>

    <form method="dialog" class="am-actions">
      <button class="am-btn-proceed" style="width:100%;">Got it — Close</button>
    </form>

  </div>
</dialog>


<dialog id="aboutModal" class="am-backdrop hidden">
  <div class="am-box am-box--terms">

   <form method="dialog">
      <button class="am-close" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </form>

    <div class="am-header">
      <div class="am-icon-ring am-icon-ring--sm">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <h2 class="am-title am-title--sm">ABOUT US</h2>
    </div>

    <div class="am-terms-body">
      <p><strong>VJAYDATAPLUS</strong> provides affordable, reliable data bundles across MTN, AirtelTigo, and Telecel. We focus on speed, transparency, and a smooth purchase experience—so you can fund once and manage everything from your dashboard.</p>
    <p>Our promise is simple: fair pricing, clear status updates, and responsive support. Whether you’re topping up for personal use or managing multiple lines, VJAYDATAPLUS helps you stay connected—with ease.</p>
       <p class="mb-0"><em>Team VJAYDATAPLUS.</em></p>
    </div>

    <form method="dialog" class="am-actions">
      <button class="am-btn-proceed" style="width:100%;">Got it — Close</button>
    </form>

  </div>
</dialog>

<dialog id="privacyModal" class="am-backdrop hidden">
  <div class="am-box am-box--terms">

   <form method="dialog">
      <button class="am-close" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </form>

    <div class="am-header">
      <div class="am-icon-ring am-icon-ring--sm">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <h2 class="am-title am-title--sm">Privacy Policy</h2>
    </div>

    <div class="am-terms-body">
       <p>Welcome to our website. This Privacy Policy describes how we collect, use, disclose, and protect your personal information. By using our services, you agree to the terms outlined in this policy.</p>

          <h6 class="fw-bold mt-3 text-dark">Information We Collect</h6>
          <p><strong>Personal Information:</strong> We may collect personal information, such as your name, email address, and payment details, when you use our services.</p>
          <p><strong>Usage Data:</strong> We automatically collect information about how you interact with our website and services, including your IP address, browser type, and pages visited.</p>

          <h6 class="fw-bold mt-3 text-dark">How We Use Your Information</h6>
          <p><strong>Service Delivery:</strong> We use your personal information to deliver the services you've requested, including processing orders and providing customer support.</p>
          <p><strong>Communications:</strong> We may contact you with important service-related announcements, newsletters, and promotional offers based on your preferences.</p>

          <h6 class="fw-bold mt-3 text-dark">Data Security</h6>
          <p>We implement industry-standard security measures to protect your personal information from unauthorized access, disclosure, alteration, and destruction.</p>

          <h6 class="fw-bold mt-3 text-dark">Information Sharing</h6>
          <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as required by law.</p>

          <h6 class="fw-bold mt-3 text-dark">Cookies and Tracking Technologies</h6>
          <p>We use cookies and similar tracking technologies to enhance your experience, gather usage information, and improve our services.</p>

          <h6 class="fw-bold mt-3 text-dark">Updates</h6>
          <p>We reserve the right to update this Privacy Policy at any time. We'll notify you of any significant changes through the contact information you provide.</p>

          <h6 class="fw-bold mt-3 text-dark">Contact Us</h6>
          <p>If you have any questions or concerns about this Privacy Policy, please contact us at our panel support.</p>

          <p class="mb-0"><em>Team VJAYDATAPLUS.</em></p>
    </div>

    <form method="dialog" class="am-actions">
      <button class="am-btn-proceed" style="width:100%;">Got it — Close</button>
    </form>

  </div>
</dialog>




<!-- ===== STYLES ===== -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Inter:wght@400;500&display=swap');

/* ---- Backdrop / dialog reset ---- */
.am-backdrop {
  border: none;
  background: transparent;
  padding: 0;
  max-width: 100vw;
  max-height: 100vh;
  width: 100%;
  height: 100%;
  display: grid;
  place-items: center;
  overflow: hidden;
}

.am-backdrop::backdrop {
  background: rgba(10, 14, 26, 0.65);
  backdrop-filter: blur(6px);
}

.am-backdrop[open] {
  animation: am-fade-in 0.25s ease;
}

@keyframes am-fade-in {
  from { opacity: 0; }
  to   { opacity: 1; }
}

/* ---- Modal box ---- */
.am-box {
  font-family: 'Sora', sans-serif;
  background: #fff;
  border-radius: 20px;
  width: min(520px, 94vw);
  max-height: 90vh;
  overflow-y: auto;
  padding: 36px 32px 28px;
  position: relative;
  box-shadow: 0 32px 80px rgba(0,0,0,0.18), 0 0 0 1px rgba(0,0,0,0.05);
  animation: am-slide-up 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  scrollbar-width: thin;
  scrollbar-color: #e2e8f0 transparent;
}

.am-box--terms {
  width: min(480px, 94vw);
}

@keyframes am-slide-up {
  from { transform: translateY(30px) scale(0.97); opacity: 0; }
  to   { transform: translateY(0) scale(1);       opacity: 1; }
}

/* ---- Close button ---- */
.am-close {
  position: absolute;
  top: 16px;
  right: 16px;
  background: #f1f5f9;
  border: none;
  border-radius: 50%;
  width: 36px;
  height: 36px;
  display: grid;
  place-items: center;
  cursor: pointer;
  color: #64748b;
  transition: background 0.2s, color 0.2s;
}

.am-close:hover {
  background: #e2e8f0;
  color: #1e293b;
}

/* ---- Header ---- */
.am-header {
  text-align: center;
  margin-bottom: 28px;
}

.am-badge {
  display: inline-block;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.12em;
  color: #f59e0b;
  background: #fefce8;
  border: 1px solid #fde68a;
  border-radius: 50px;
  padding: 3px 12px;
  margin-bottom: 14px;
}

.am-icon-ring {
  width: 68px;
  height: 68px;
  border-radius: 50%;
  background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
  display: grid;
  place-items: center;
  margin: 0 auto 16px;
  color: #fff;
  box-shadow: 0 8px 24px rgba(59, 130, 246, 0.35);
}

.am-icon-ring--sm {
  width: 52px;
  height: 52px;
}

.am-title {
  font-size: 24px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 8px;
  line-height: 1.25;
}

.am-title--sm {
  font-size: 20px;
}

.am-subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  color: #64748b;
  line-height: 1.6;
  margin: 0;
  padding: 0 12px;
}

/* ---- Benefits ---- */
.am-benefits {
  display: flex;
  flex-direction: column;
  gap: 14px;
  margin-bottom: 22px;
}

.am-benefit {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 14px 16px;
  border-radius: 12px;
  background: #f8fafc;
  border: 1px solid #f1f5f9;
  transition: border-color 0.2s, background 0.2s;
}

.am-benefit:hover {
  background: #eff6ff;
  border-color: #bfdbfe;
}

.am-benefit-icon {
  flex-shrink: 0;
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: linear-gradient(135deg, #dbeafe, #eff6ff);
  display: grid;
  place-items: center;
  color: #2563eb;
}

.am-benefit-text {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.am-benefit-text strong {
  font-size: 14px;
  font-weight: 600;
  color: #1e293b;
}

.am-benefit-text span {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: #64748b;
  line-height: 1.5;
}

/* ---- Terms notice ---- */
.am-terms-notice {
  font-family: 'Inter', sans-serif;
  font-size: 12.5px;
  color: #94a3b8;
  text-align: center;
  margin-bottom: 20px;
}

.am-terms-link {
  background: none;
  border: none;
  padding: 0;
  font-size: inherit;
  font-family: inherit;
  color: #2563eb;
  cursor: pointer;
  text-decoration: underline;
  text-underline-offset: 2px;
  transition: color 0.2s;
}

.am-terms-link:hover {
  color: #1d4ed8;
}

/* ---- Action buttons ---- */
.am-actions {
  display: flex;
  gap: 12px;
}

.am-btn-close {
  flex: 1;
  height: 48px;
  border-radius: 12px;
  border: 1.5px solid #e2e8f0;
  background: #fff;
  font-family: 'Sora', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #475569;
  cursor: pointer;
  transition: all 0.2s;
}

.am-btn-close:hover {
  background: #f8fafc;
  border-color: #cbd5e1;
  color: #1e293b;
}

.am-btn-proceed {
  flex: 2;
  height: 48px;
  border-radius: 12px;
  border: none;
  background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
  font-family: 'Sora', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  cursor: pointer;
  text-decoration: none;
  display: grid;
  place-items: center;
  box-shadow: 0 4px 16px rgba(59, 130, 246, 0.35);
  transition: all 0.2s;
}

.am-btn-proceed:hover {
  background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
  box-shadow: 0 6px 20px rgba(59, 130, 246, 0.45);
  transform: translateY(-1px);
  color: #fff;
}

/* ---- Terms body ---- */
.am-terms-body {
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  color: #475569;
  line-height: 1.7;
  max-height: 340px;
  overflow-y: auto;
  padding-right: 6px;
  margin-bottom: 24px;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 transparent;
}

.am-terms-body h4 {
  font-family: 'Sora', sans-serif;
  font-size: 13px;
  font-weight: 700;
  color: #1e293b;
  margin: 18px 0 4px;
  text-transform: uppercase;
  letter-spacing: 0.06em;
}

.hidden {
  display: none !important;
}


.am-terms-body h4:first-child { margin-top: 0; }

.am-terms-body p { margin: 0 0 4px; }

/* ---- Responsive ---- */
@media (max-width: 480px) {
  .am-box {
    padding: 28px 20px 22px;
    border-radius: 16px;
  }

  .am-title { font-size: 20px; }

  .am-actions {
    flex-direction: column;
  }

  .am-btn-close, .am-btn-proceed {
    flex: unset;
    width: 100%;
  }
}
</style>

<!-- ===== SCRIPT ===== -->

<dialog id="termsModal" class="am-backdrop hidden">
   <!-- content -->
</dialog>
