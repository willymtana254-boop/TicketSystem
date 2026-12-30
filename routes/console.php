<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('helpdesk:rotate')->daily();
Schedule::command('helpdesk:escalate')->hourly();