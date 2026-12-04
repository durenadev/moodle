<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.


/**
 * Verifies that the web service password login endpoint (login/token.php) is disabled.
 *
 * @package    core
 * @category   check
 * @copyright  2026 Moodle Pty Ltd
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace core\check\security;

use core\check\check;
use core\check\result;

/**
 * Verifies that the web service password login endpoint (login/token.php) is disabled.
 *
 * @copyright  2026 Moodle Pty Ltd
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class wspasswordlogin extends check {
    #[\Override]
    public function get_name(): string {
        return get_string('check_wspasswordlogin_name', 'report_security');
    }

    #[\Override]
    public function get_action_link(): ?\action_link {
        return new \action_link(
            new \moodle_url('/admin/settings.php', ['section' => 'webserviceprotocols'], 'admin-enablewspasswordlogin'),
            get_string('manageprotocols', 'webservice')
        );
    }

    #[\Override]
    public function get_result(): result {
        global $CFG;
        $details = get_string('check_wspasswordlogin_details', 'report_security');
        if (!empty($CFG->enablewspasswordlogin)) {
            $status = result::WARNING;
            $summary = get_string('check_wspasswordlogin_warning', 'report_security');
        } else {
            $status = result::OK;
            $summary = get_string('check_wspasswordlogin_ok', 'report_security');
        }
        return new result($status, $summary, $details);
    }
}
