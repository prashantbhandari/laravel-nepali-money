<?php

arch('it will not use debugging functions')
    ->expect(['dd', 'dump', 'ray'])
    ->each->not->toBeUsed();

arch('support classes do not depend on Laravel')
    ->expect('PrashantBhandari\NepaliMoney\Support')
    ->not->toUse('Illuminate');
