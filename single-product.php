<?php
get_header(); 

global $product;

if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();
        
        $product_title = get_the_title();
        $product_price = $product->get_price();
        $product_regular_price = $product->get_regular_price();
        $product_sale_price = $product->get_sale_price();
        $product_description = get_the_content();
        $product_image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
        
        
        $discount_percentage = 0;
        if ( $product_regular_price > $product_sale_price ) {
            $discount_percentage = round( ( ( $product_regular_price - $product_sale_price ) / $product_regular_price ) * 100 );
        }
        
        
        function hodcode_convert_to_persian_numbers( $number ) {
            $persian_numbers = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
            $english_numbers = range(0, 9);
            return str_replace($english_numbers, $persian_numbers, $number);
        }
        $persian_discount = hodcode_convert_to_persian_numbers( $discount_percentage );
        ?>

        <div class="container mx-auto p-4">
            <div class="flex flex-col gap-8">
                <div class="w-1/2 mx-auto">
                    <img src="<?php echo esc_url( $product_image_url ); ?>" alt="<?php echo esc_attr( $product_title ); ?>" class="max-h-96 w-full object-contain">
                </div>
    
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h1 class="text-2xl font-bold"><?php echo esc_html( $product_title ); ?></h1>
                        <div class="flex items-center space-x-2 space-x-reverse">
                            <?php if ( $discount_percentage > 0 ): ?>
                                <span class="bg-red-500 text-white text-md px-3 py-1 rounded-full"><?php echo $persian_discount; ?>%</span>
                            <?php endif; ?>
                            <div>
                                <?php if ( $product_regular_price ): ?>
                                    <span class="text-gray-500 line-through text-sm"><?php echo wc_price( $product_regular_price ); ?></span>
                                <?php endif; ?>
                                <span class="text-3xl font-bold text-red-500"><?php echo wc_price( $product_price ); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="text-gray-300 mt-4 leading-relaxed">
                        <?php echo $product_description; ?>
                    </div>
    
                    <div class="p-2 border-t border-gray-700 flex">
                <button class=" py-2 px-4 rounded-full bg-red-600 text-white hover:bg-red-700 transition-colors duration-300"><i class="fas fa-shopping-cart ml-2"></i>افزودن به سبد</button>
           </div>
    
                    <div class="mt-8">
                        <h2 class="text-lg font-bold mb-2">ویژگی‌ها</h2>
                        <ul class="list-disc list-inside text-gray-400">
                            <li>عالی</li>
                            <li>ارزان</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<p class="text-center text-red-500 text-xl">محصول مورد نظر یافت نشد.</p>';
}

get_footer();
?>