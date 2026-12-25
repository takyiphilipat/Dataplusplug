

@php
    $features = \App\Models\FeatureItem::where('is_active', true)->orderBy('sort_order')->get();
@endphp

@if($features->isNotEmpty())
<section class="cfeature-bar">
    <div class="feature-wrapper" style="--desktop-cols: {{ $features->count() * 2 - 1 }}">
        @foreach($features as $feature)
            <div class="feature-item">
                <i class="{{ $feature->icon }} feature-icon"
                     style="{{ \App\Support\FaIcons::style($feature->icon) }}"></i>
                <h4>{{ $feature->title }}</h4>
                <p>{{ $feature->text }}</p>
            </div>
            @unless($loop->last)
                <div class="feature-divider"></div>
            @endunless
        @endforeach
    </div>
</section>
@endif
<style>

.cfeature-bar {
    width: 100%;
    padding: 50px 0;
    display: flex;
    justify-content: center;
}

.feature-wrapper {
    width: 90%;
    max-width: 1200px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 6px 22px rgba(0,0,0,0.08);
    padding: 30px 20px;
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    align-items: center;
    text-align: center;
}

/* Feature Items */
.feature-item {
    grid-column: span 1;
    padding: 10px;
}

.feature-icon {
    font-size: 34px;
    color: #000000;
    margin-bottom: 10px;
}

.feature-item h4 {
    font-size: 17px;
    font-weight: 700;
    color: #134f5c;
    margin-bottom: 5px;
}

.feature-item p {
    font-size: 14px;
    color: #333;
    line-height: 1.4;
}

/* Vertical Divider */
.feature-divider {
    width: 1px;
    height: 60px;
    background: #d8d8d8;
    margin: auto;
}

/* =====================================
   RESPONSIVE â€“ TABLETS (2 PER ROW)
===================================== */

@media (max-width: 900px) {
    .feature-wrapper {
        grid-template-columns: repeat(4, 1fr);
        row-gap: 20px;
        column-gap: 10px;
        padding: 25px;
    }

    .feature-divider {
        display: none;
    }
}

/* =====================================
   RESPONSIVE â€“ SMALL MOBILE (2 PER ROW)
===================================== */

@media (max-width: 600px) {
    .feature-wrapper {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        padding: 20px 15px;
    }

    .feature-item {
        padding: 12px 5px;
    }

    .feature-item h4 {
        font-size: 16px;
    }

    .feature-icon {
        font-size: 30px;
    }

    .feature-divider {
        display: none;
    }
}

/* =====================================
   VERY SMALL DEVICES
===================================== */

@media (max-width: 400px) {
    .feature-wrapper {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .feature-item p {
        font-size: 13px;
    }
}
</style>
