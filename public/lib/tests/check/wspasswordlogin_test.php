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

namespace core\check\security;

use core\check\result;

/**
 * Tests for the web service password login security check.
 *
 * @package    core
 * @category   test
 * @copyright  2026 Moodle Pty Ltd
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(wspasswordlogin::class)]
final class wspasswordlogin_test extends \advanced_testcase {
    /**
     * The check is OK when disabled and a warning when enabled.
     */
    public function test_get_result(): void {
        $this->resetAfterTest();
        $check = new wspasswordlogin();

        set_config('enablewspasswordlogin', 0);
        $this->assertEquals(result::OK, $check->get_result()->get_status());

        set_config('enablewspasswordlogin', 1);
        $this->assertEquals(result::WARNING, $check->get_result()->get_status());
    }
}
