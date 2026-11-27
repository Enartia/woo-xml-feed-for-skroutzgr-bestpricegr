<?php

namespace Papaki\SkroutzBestPriceXMLFeed\Admin;

use Papaki\SkroutzBestPriceXMLFeed\Admin\Pages\CreateXMLFeedsPage;
use Papaki\SkroutzBestPriceXMLFeed\Admin\Pages\PluginMainPage;
use Papaki\SkroutzBestPriceXMLFeed\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

use Papaki\SkroutzBestPriceXMLFeed\Traits\Singleton;

class Admin {
    use Singleton;

    protected function init(): void {
        add_action( 'admin_menu', [ $this, 'admin_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_scripts' ] );

        PluginMainPage::get_instance();
        CreateXMLFeedsPage::get_instance();
    }

    /**
     * Add the plugin to the admin menu.
     *
     * @return void
     */
    public function admin_menu(): void {
        add_menu_page(
            Plugin::name(),
            Plugin::name(),
            'manage_options',
            Plugin::key(),
            null,
            Plugin::url( 'images/xml-icon.png' ),
            3,
        );
    }

    public function enqueue_admin_scripts( $hook ): void {
        if ( strpos( $hook, Plugin::key() ) === false ) {
            return;
        }

        wp_enqueue_style( 'woocommerce_admin_styles' );
        wp_enqueue_style( 'skroutz-bestprice-admin', Plugin::url( 'assets/css/admin.css' ), [], Plugin::version() );
        wp_enqueue_script( 'skroutz-bestprice-admin', Plugin::url( 'assets/js/admin.js' ), [ 'jquery', 'selectWoo' ], Plugin::version(), true );
    }
}
