<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><priority>1.0</priority><changefreq>daily</changefreq></url>
    <url><loc>{{ route('about') }}</loc><priority>0.8</priority><changefreq>monthly</changefreq></url>
    <url><loc>{{ route('products') }}</loc><priority>0.9</priority><changefreq>weekly</changefreq></url>
    <url><loc>{{ route('testimonials') }}</loc><priority>0.7</priority><changefreq>monthly</changefreq></url>
    <url><loc>{{ route('contact') }}</loc><priority>0.6</priority><changefreq>yearly</changefreq></url>
    @foreach($products as $product)
    <url><loc>{{ route('product.show', $product->slug) }}</loc><priority>0.6</priority><changefreq>weekly</changefreq></url>
    @endforeach
</urlset>