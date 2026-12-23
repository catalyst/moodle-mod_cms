<?php
// This file is part of Moodle - https://moodle.org/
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
 * Event listeners
 *
 * @package   mod_cms
 * @author    Jason den Dulk <jasondendulk@catalyst-au.net>
 * @copyright 2023, Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => 'core\event\role_assigned',
        'callback' => '\mod_cms\local\datasource\roles::on_role_changed',
    ],
    [
        'eventname' => 'core\event\role_unassigned',
        'callback' => '\mod_cms\local\datasource\roles::on_role_changed',
    ],
    [
        'eventname' => 'core_customfield\event\field_created',
        'callback' => '\mod_cms\local\datasource\course::on_course_customfield_changed',
    ],
    [
        'eventname' => 'core_customfield\event\field_updated',
        'callback' => '\mod_cms\local\datasource\course::on_course_customfield_changed',
    ],
    [
        'eventname' => 'core_customfield\event\field_deleted',
        'callback' => '\mod_cms\local\datasource\course::on_course_customfield_changed',
    ],
];
