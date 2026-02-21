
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
            <h1 class="heading" data-aos="fade-up">
               Track Your Order With Your Beneficiary Number
            </h1>
            <form
            action="{{ route('search.results') }}"
            method="GET"
            class="narrow-w form-search d-flex align-items-stretch mb-3"
            data-aos="fade-up"
            data-aos-delay="200">
            <input
                type="text"
                name="beneficiary_number"
                class="form-control px-4"
                placeholder="Enter Beneficiary Number"
                value="{{ request('beneficiary_number') }}"
            />
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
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

