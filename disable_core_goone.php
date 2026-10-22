<?php
/**
 * This file is part of Totara Learn
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * @package    contentmarketplace_goone2
 * @copyright  2026 onwards Androgogic Pty Ltd
 * @author     Kirill Astashov <kirill.astashov@androgogic.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Disables the core Go1 content marketplace (contentmarketplace_goone) and returns to the General settings tab.

use totara_contentmarketplace\plugininfo\contentmarketplace;

require_once(dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/config.php');

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url('/totara/contentmarketplace/contentmarketplaces/goone2/disable_core_goone.php');

require_login();
require_capability('totara/contentmarketplace:config', $context);
require_sesskey();

$core_goone = contentmarketplace::plugin('goone', false);
if ($core_goone !== null) {
    $core_goone->disable();
}

redirect(
    new moodle_url('/totara/contentmarketplace/contentmarketplaces/goone2/config.php', ['tab' => 'general']),
    get_string('coregoonedisabled', 'contentmarketplace_goone2'),
    null,
    \core\output\notification::NOTIFY_SUCCESS
);
