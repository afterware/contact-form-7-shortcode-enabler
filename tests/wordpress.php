<?php
if ( class_exists( 'WPCF7_ContactForm' ) ) {
    wp_set_current_user( 1 );
    add_shortcode( 'afterware_greeting', static function () { return 'Fixture greeting'; } );
    $form = WPCF7_ContactForm::get_template();
    $form->set_properties( array( 'form' => '[afterware_greeting] [text your-name] [submit "Send"]' ) );
    $form->save();
    $html = $form->form_html();
    if ( ! str_contains( $html, 'Fixture greeting' ) || ! str_contains( $html, 'your-name' ) || str_contains( $html, '[afterware_greeting]' ) ) throw new RuntimeException( 'Form rendering did not expand the custom shortcode and the native form tag.' );
    echo "PASS dependency integration: Contact Form 7 shortcode rendering\n";
}
