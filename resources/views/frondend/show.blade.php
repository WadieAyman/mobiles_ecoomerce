@extends('frondend.parent')

@section('title', $product->title)

@section('styles')
    <style>
        .product-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
            direction: rtl;
            font-family: system-ui, -apple-system, sans-serif;
        }

        @media (max-width: 768px) {
            .product-wrapper {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        .main-image-box {
            width: 100%;
            height: 420px;
            border-radius: 16px;
            overflow: hidden;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-image-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .product-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .price-box {
            margin: 1.5rem 0;
            display: flex;
            align-items: baseline;
            gap: 1rem;
        }

        .current-price {
            font-size: 2rem;
            font-weight: 800;
            color: #059669;
        }

        .vat-inclusive {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .option-group {
            margin-bottom: 1.25rem;
        }

        .option-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .options-container {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .attr-btn {
            padding: 10px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: #ffffff;
            color: #1f2937;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .attr-btn:hover {
            border-color: #f59e0b;
        }

        .attr-btn.active {
            border-color: #f59e0b;
            background-color: #fffbeb;
            color: #b45309;
            font-weight: 700;
        }

        .installment-banner {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 1rem;
            margin: 1.5rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pay-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: bold;
        }

        .tamara {
            background: #fee2e2;
            color: #991b1b;
        }

        .tabby {
            background: #dcfce7;
            color: #166534;
        }

        .btn-add-cart {
            width: 100%;
            padding: 1rem;
            background-color: #f59e0b;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-add-cart:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
        }
    </style>
@endsection

@section('content')

    @php
        // تحويل البيانات لـ Array
        $rawvariations = $product->variations;
        if (is_string($rawvariations)) {
            $rawvariations = json_decode($rawvariations, true) ?? [];
        }

        $variations = collect($rawvariations);
        $firstvariation = $variations->first();

        // تجميع الخيارات بشكل دقيق ونظيف
        $groupedAttributes = [];

        foreach ($variations as $variant) {
            $attrs = $variant['attributes'] ?? [];
            if (is_string($attrs)) {
                $attrs = json_decode($attrs, true) ?? [];
            }

            if (is_array($attrs)) {
                foreach ($attrs as $key => $value) {
                    // تنظيف المفتاح والقيمة كلياً
                    $cleanKey = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $key)));
                    $displayName = trim(str_replace(':', '', $key));

                    if (!isset($groupedAttributes[$cleanKey])) {
                        $groupedAttributes[$cleanKey] = [
                            'name' => $displayName,
                            'values' => [],
                        ];
                    }

                    $cleanValDisplay = trim($value);
                    if (!in_array($cleanValDisplay, $groupedAttributes[$cleanKey]['values'])) {
                        $groupedAttributes[$cleanKey]['values'][] = $cleanValDisplay;
                    }
                }
            }
        }
    @endphp

    <div class="product-wrapper">
        <!-- الصورة -->
        <div class="gallery-container">
            <div class="main-image-box">
                @php
                    $imgSrc = !empty($firstvariation['image'])
                        ? Storage::url($firstvariation['image'])
                        : Storage::url($product->image);
                @endphp
                <img id="main-product-image" src="{{ $imgSrc }}" alt="{{ $product->title }}">
            </div>
        </div>

        <!-- المعلومات -->
        <div class="product-info">
            <h1 class="product-title">{{ $product->title }}</h1>

            <div class="price-box">
                <span class="current-price" id="display-price">
                    {{ number_format($firstvariation['price'] ?? $product->price, 2) . '$' }}
                </span>
                <span class="vat-inclusive">شامل ضريبة القيمة المضافة</span>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variation_id" id="selected-variation-id"
                    value="{{ $firstvariation['id'] ?? '' }}">

                <!-- أزرار الاختيار -->
                @foreach ($groupedAttributes as $cleanKey => $group)
                    <div class="option-group">
                        <div class="option-title">اختر {{ $group['name'] }}:</div>
                        <div class="options-container">
                            @foreach ($group['values'] as $value)
                                <button type="button" class="attr-btn {{ $loop->first ? 'active' : '' }}"
                                    data-key="{{ $cleanKey }}" data-value="{{ trim($value) }}"
                                    onclick="selectOption('{{ $cleanKey }}', '{{ trim($value) }}', this)">
                                    {{ $value }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- حاسبة الأقساط -->
                <div class="installment-banner">
                    <div>
                        <div>قسّمها على 4 دفعات بقيمة <strong
                                id="installment-price">{{ number_format(($firstvariation['price'] ?? $product->price) / 4, 2) }}</strong>$/شهر
                        </div>
                        <div style="color: #6b7280; font-size: 0.8rem;">بدون فوائد أو رسوم تأخير.</div>
                    </div>
                    <div style="display: flex; gap: 0.4rem;">
                        <span class="pay-badge tamara">تمارا</span>
                        <span class="pay-badge tabby">تابي</span>
                    </div>
                </div>

                <button type="submit" class="btn-add-cart" id="submit-btn">إضافة إلى السلة</button>
            </form>
        </div>
    </div>

    <script>
        let rawData = @json($rawvariations);
        if (typeof rawData === 'string') {
            try {
                rawData = JSON.parse(rawData);
            } catch (e) {}
        }

        // تنظيف خيارات JS لتقبل أي اختلاف في المسافات أو حالة الأحرف
        const cleanvariations = (rawData || []).map(variant => {
            let attrs = variant.attributes || {};
            if (typeof attrs === 'string') {
                try {
                    attrs = JSON.parse(attrs);
                } catch (e) {}
            }

            const cleanAttrs = {};
            if (typeof attrs === 'object') {
                Object.keys(attrs).forEach(k => {
                    // إزالة كافة الرموز والمسافات وتحويل الأحرف لصغيرة
                    const cleanKey = k.toLowerCase().replace(/[^a-z0-9]/g, '');
                    const cleanVal = String(attrs[k]).toLowerCase().replace(/\s+/g, ' ').trim();
                    cleanAttrs[cleanKey] = cleanVal;
                });
            }
            return {
                ...variant,
                cleanAttributes: cleanAttrs
            };
        });

        let currentSelection = {};

        document.addEventListener('DOMContentLoaded', () => {
            // تحديد الخيارات الافتراضية النشطة عند بداية فتح الصفحة
            document.querySelectorAll('.attr-btn.active').forEach(btn => {
                const key = btn.getAttribute('data-key');
                const val = btn.getAttribute('data-value');
                currentSelection[key] = val.toLowerCase().replace(/\s+/g, ' ').trim();
            });

            findAndUpdatevariation();
        });

        function selectOption(key, value, btn) {
            // حفظ الخيار بالنص المنظف
            currentSelection[key] = value.toLowerCase().replace(/\s+/g, ' ').trim();

            // تحديث التصميم للأزرار
            const parentGroup = btn.closest('.option-group');
            parentGroup.querySelectorAll('.attr-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            findAndUpdatevariation();
        }

        function findAndUpdatevariation() {
            // البحث عن أقرب تنوع يطابق القيم المحددة
            let matched = cleanvariations.find(variant => {
                return Object.keys(currentSelection).every(key => {
                    return variant.cleanAttributes[key] === currentSelection[key];
                });
            });

            // إذا لم يجد مطابقة كاملة، يبحث عن أي تنوع يحتوي الخيار الجديد للتركيب التلقائي
            if (!matched && Object.keys(currentSelection).length > 0) {
                matched = cleanvariations.find(variant => {
                    return Object.keys(currentSelection).some(key => {
                        return variant.cleanAttributes[key] === currentSelection[key];
                    });
                });
            }

            const priceEl = document.getElementById('display-price');
            const installmentEl = document.getElementById('installment-price');
            const varInput = document.getElementById('selected-variation-id');
            const submitBtn = document.getElementById('submit-btn');
            const mainImg = document.getElementById('main-product-image');

            if (matched) {
                const price = parseFloat(matched.price);
                if (priceEl) priceEl.innerText = `${price.toFixed(2)}$`;
                if (installmentEl) installmentEl.innerText = (price / 4).toFixed(2);
                if (varInput) varInput.value = matched.id;

                if (matched.image && mainImg) {
                    mainImg.src = `/storage/${matched.image}`;
                }

                if (submitBtn) {
                    if (matched.stock && parseInt(matched.stock) <= 0) {
                        submitBtn.disabled = true;
                        submitBtn.innerText = 'نفذت الكمية';
                    } else {
                        submitBtn.disabled = false;
                        submitBtn.innerText = 'إضافة إلى السلة';
                    }
                }
            } else {
                if (priceEl) priceEl.innerText = 'غير متوفر بهذا الخيار';
                if (installmentEl) installmentEl.innerText = '0.00';
                if (varInput) varInput.value = '';
                if (submitBtn) submitBtn.disabled = true;
            }
        }
    </script>
@endsection
