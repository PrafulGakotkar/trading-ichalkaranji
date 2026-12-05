<?php
/**
 * Add data-wf-field on nearest ancestor col-* div for each field id.
 * Usage: php tools/_wf_tag_fields.php path/to/view.php id1,id2,id3
 */
if ($argc < 3) {
    fwrite(STDERR, "Usage: php tools/_wf_tag_fields.php <view.php> id1,id2,...\n");
    exit(1);
}
$file = $argv[1];
$ids = array_filter(array_map('trim', explode(',', $argv[2])));
$c = file_get_contents($file);
if ($c === false) {
    fwrite(STDERR, "Cannot read $file\n");
    exit(1);
}

foreach ($ids as $id) {
    if (preg_match('/\bdata-wf-field="' . preg_quote($id, '/') . '"/', $c)) {
        echo "SKIP $id (already tagged)\n";
        continue;
    }
    $needle = 'id="' . $id . '"';
    $pos = strpos($c, $needle);
    if ($pos === false) {
        // try name= for some fields
        $needle = 'name="' . $id . '"';
        $pos = strpos($c, $needle);
    }
    if ($pos === false) {
        echo "MISS $id\n";
        continue;
    }
    // Search backwards for opening <div ... class="...col-...
    $searchFrom = $pos;
    $found = false;
    for ($i = 0; $i < 12; $i++) {
        $divPos = strrpos(substr($c, 0, $searchFrom), '<div');
        if ($divPos === false) {
            break;
        }
        $endTag = strpos($c, '>', $divPos);
        if ($endTag === false || $endTag > $pos) {
            break;
        }
        $openTag = substr($c, $divPos, $endTag - $divPos + 1);
        $isCol = preg_match('/\bcol-(?:xs|sm|md|lg|xl|xxl)-\d+/', $openTag)
            || preg_match('/\bcol-\d+\b/', $openTag)
            || strpos($openTag, 'scan-field') !== false;
        if ($isCol && strpos($openTag, 'data-wf-field') === false) {
            $newTag = rtrim(substr($openTag, 0, -1)) . ' data-wf-field="' . $id . '">';
            $c = substr($c, 0, $divPos) . $newTag . substr($c, $endTag + 1);
            echo "OK $id\n";
            $found = true;
            break;
        }
        $searchFrom = $divPos;
    }
    if (!$found) {
        echo "MISS $id\n";
    }
}
file_put_contents($file, $c);
