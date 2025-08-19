<?php
get_header(); 
?>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

    <?php
$args = array(
    'post_type' => 'product',
    'posts_per_page' => 6,
    'orderby' => 'date',
    'order' => 'DESC',
);
$products_query = new WP_Query( $args );

if ( $products_query->have_posts() ) {
    while ( $products_query->have_posts() ) {
        $products_query->the_post();
        global $product;
        
        $product_title = get_the_title();
        $product_price = $product->get_price();
        $product_regular_price = $product->get_regular_price();
        $product_sale_price = $product->get_sale_price();
        $product_permalink = get_permalink();
        $product_thumbnail_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
        $product_category = wc_get_product_category_list( get_the_ID(), ', ' );
        
        $discount_percentage = 0;
        if ( $product_regular_price > $product_sale_price ) {
            $discount_percentage = round( ( ( $product_regular_price - $product_sale_price ) / $product_regular_price ) * 100 );
        }

        echo '<div class="bg-gray-900 rounded-lg shadow-lg overflow-hidden flex flex-col justify-between">';
        echo '    <a href="' . esc_url( $product_permalink ) . '" class="block">';
        echo ' <div class="w-full h-48 bg-white flex items-center justify-center">';
        echo '     <img src="' . esc_url( $product_thumbnail_url ) . '" alt="' . esc_attr( $product_title ) . '" class="max-h-full max-w-full object-contain">';
        echo ' </div>';
        echo '    </a>';
        echo '    <div class="p-4 flex-grow">';
        
        echo '        <h2 class="text-lg font-bold mt-1 mb-2">' . esc_html( $product_title ) . '</h2>';
        echo '        <span class="text-sm text-gray-400">' . $product_category . '</span>';
        echo '<div class="flex items-center justify-between">';
        
        if ( $discount_percentage > 0 ) {
            echo '    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">' . $discount_percentage . '%</span>';
        }
        
        echo '    <div class="flex items-center space-x-2">';
        if ( $product_regular_price ) {
             echo '        <span class="text-sm text-gray-500 line-through">' . wc_price( $product_regular_price ) . '</span>&nbsp;&nbsp;';
        }
        echo '        <span class="text-2xl font-bold text-red-500">' . wc_price( $product_price ) . '</span>';
        echo '    </div>';
        echo '</div>';
        echo '    </div>';
        echo '    <div class="p-4 border-t border-gray-700 flex space-x-2 space-x-reverse">';
        echo '        <button class="flex-1 py-2 px-4 rounded-full bg-red-600 text-white hover:bg-red-700 transition-colors duration-300">افزودن به سبد</button>';
        echo '        <a href="' . esc_url( $product_permalink ) . '" class="flex-1 text-center py-2 px-4 rounded-full border border-gray-600 text-gray-300 hover:bg-gray-700 transition-colors duration-300">مشاهده جزئیات</a>';
        echo '    </div>';
        echo '</div>';
    }
    wp_reset_postdata();
} else {
    echo '<p>هیچ محصولی یافت نشد.</p>';
}
?>

</section>

<div class="flex justify-center mt-8 space-x-2 space-x-reverse">
    <a href="#" class="py-2 px-4 rounded-md border border-gray-700 bg-gray-800 hover:bg-gray-700 text-gray-400">قبلی</a>
    <a href="#" class="py-2 px-4 rounded-md border border-red-600 bg-red-600 text-white hover:bg-red-700">1</a>
    <a href="#" class="py-2 px-4 rounded-md border border-gray-700 bg-gray-800 hover:bg-gray-700 text-gray-400">2</a>
    <a href="#" class="py-2 px-4 rounded-md border border-gray-700 bg-gray-800 hover:bg-gray-700 text-gray-400">بعدی</a>
</div>

<?php 
get_footer(); 
?>