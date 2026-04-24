<?php
$tmpPath = sys_get_temp_dir() . '/dummy_test.tmp';
file_put_contents($tmpPath, 'test');
$file = new \Illuminate\Http\UploadedFile($tmpPath, 'dummy_test.tmp', null, null, true);
echo "getPathname: " . ($file->getPathname() ?: 'null') . "\n";
echo "getRealPath: " . ($file->getRealPath() ?: 'false') . "\n";
@unlink($tmpPath);

