
    <div class="hero">
      <div class="hero-slide">
        <div
          class="img overlay"
          style="background-image: url('assets/images/girl.webp')"
        ></div>
        <div
          class="img overlay"
          style="background-image: url('assets/images/togther.webp')"
        ></div>
        <div
          class="img overlay"
          style="background-image: url('assets/images/plan.webp')"
        ></div>
      </div>

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center">
           <h1 class="heading mb-3" data-aos="fade-up">
                {{ $heading ?? 'Easiest way to buy your data bundles' }}
            </h1>

          @if(!empty($subheading))
            <p class="text-white-50 hero-subheading" data-aos="fade-up" data-aos-delay="100">
                {{ $subheading }}
            </p>
            @endif
         </div>
        </div>
      </div>
    </div>

<style>
.hero-subheading {
    display: inline-block;
    padding: 0.4rem 1rem;
    border-radius: 8px;
    font-size: 1.25rem;
    font-weight: 500;
    color: #fff;
}
</style>

