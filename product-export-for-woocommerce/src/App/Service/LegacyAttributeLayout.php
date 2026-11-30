<?php

namespace Pmwpe\App\Service;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LegacyAttributeLayout
{
    // Exports with an id at or below this were saved before 1.1.0 and keep the combined Attributes columns.
    const CUTOVER_OPTION = 'pmwpe_attribute_layout_cutover_export_id';

    public static function recordCutover()
    {
        if (false !== get_option(self::CUTOVER_OPTION, false)) {
            return;
        }

        global $wpdb;

        $table = $wpdb->prefix . 'pmxe_exports';
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time read when the option is first stored
        $exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table)));
        $max_id = 0;
        if ($exists === $table) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table name is built from the trusted prefix
            $max_id = (int) $wpdb->get_var("SELECT MAX(id) FROM `{$table}`");
        }

        add_option(self::CUTOVER_OPTION, (string) $max_id, '', 'yes');
    }

    public static function isLegacyExport()
    {
        $export_id = empty(\XmlExportEngine::$exportID) ? 0 : (int) \XmlExportEngine::$exportID;
        if ($export_id <= 0) {
            return false;
        }

        $cutover = get_option(self::CUTOVER_OPTION, false);
        if (false === $cutover) {
            return false;
        }

        return $export_id <= (int) $cutover;
    }
}
