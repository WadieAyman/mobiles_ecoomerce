@extends('frondend.parent')
@section('title','الصفحة الرئيسية')
@section('content')
    <section class="hero" id="home">
        <div class="hero-text">
            <span class="badge">وصول الجيل الجديد</span>
            <h1>الذكاء الاصطناعي<br>بين يديك.</h1>
            <p>استمتع بمعالج Titan Bionic الفائق، مع نظام كاميرا رباعي سينمائي، وبطارية ديناميكية تدوم طوال اليوم.</p>
            <div class="cta-group">
                <button class="btn-primary">اطلب نيكسوس برو</button>
                <button class="btn-secondary">شاهد المؤتمر</button>
            </div>
        </div>
        <div class="hero-image">
            <div class="glow"></div>
            <div class="phone-mockup">
                <div class="phone-notch"></div>
                <p style="color: #9ca3af; font-weight: 600;">NEXUS PRO</p>
            </div>
        </div>
    </section>

    <section class="products" id="models">
        <h2 class="section-title">اختر موديلك المفصل</h2>
        <div class="product-grid">
            @foreach ($products as $product)
                <a href="{{ route('show_product', $product->id) }}" style="text-decoration: none;">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title . ' Photo' }}">
                        </div>
                        <h3>{{ $product->title }}</h3>
                        <div class="price">{{ $product->variations->min('price') . '$' }}</div>
                        <ul class="specs">
                            @foreach ($product->variations[0]->attributes as $item)
                                <li>• {{ $item }}</li>
                            @endforeach
                        </ul>
                        <a href="{{route('show_product',$product->id)}}" style="text-decoration: none;" class="btn-secondary" style="width: 100%;"> معرفة المزيد </a>
                    </div>
                </a>
            @endforeach

        </div>
    </section>
@endsection
