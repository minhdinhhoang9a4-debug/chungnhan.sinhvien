<?php

$api = 'https://script.google.com/macros/s/AKfycbwGY55BeWwZbvED4NgvyF7nnW5Bh5jN6busdVPnsb4I8C6FjQT7a9R4L9mROk-eWpym/exec';

echo file_get_contents(
    $api.'?name=Trần'
);