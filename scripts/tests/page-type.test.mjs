// The theme's hh_type_of_path() (PHP) must give every path the same type as the draft's build-site.mjs typeOf().
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';

const index = JSON.parse(readFileSync('design/ai-studio/src/data/site-index.json', 'utf8'));

test('PHP page types match the draft for all paths', () => {
  const php = `function add_filter(){} require 'wp-theme/healing-hands/inc/page-type.php';
    $in = json_decode(stream_get_contents(STDIN), true); $out = [];
    foreach ($in as $p) $out[$p['path']] = hh_type_of_path($p['path'], $p['type'] === 'post');
    echo json_encode($out);`;
  const out = JSON.parse(execFileSync('.local/php/php.exe', ['-r', php], { input: JSON.stringify(index) }).toString());
  const wrong = index.filter((p) => out[p.path] !== p.type).map((p) => `${p.path}: ${out[p.path]} ≠ ${p.type}`);
  assert.deepEqual(wrong, []);
});
