<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Built files carry a hash in their name, so they can be kept for a year (the server files cannot run here, so the text is checked). */
class BuildCacheRulesTest extends TestCase
{
    public function test_the_assets_folder_rule_sets_a_year_and_immutable(): void
    {
        $rule = file_get_contents(base_path('deploy/hostinger/build-assets.htaccess'));

        $this->assertStringContainsString('Header set Cache-Control "public, max-age=31536000, immutable"', $rule);
        $this->assertStringContainsString('<IfModule mod_headers.c>', $rule);
    }

    public function test_the_publish_script_copies_it_after_the_folder_sync(): void
    {
        $script = file_get_contents(base_path('deploy/hostinger/remote.sh'));

        $sync = strpos($script, 'rsync -a --delete public/build/');
        $copy = strpos($script, 'cp deploy/hostinger/build-assets.htaccess "$WEB/build/assets/.htaccess"');

        $this->assertNotFalse($sync);
        $this->assertNotFalse($copy);
        $this->assertGreaterThan($sync, $copy, 'the sync deletes files that are not in public/build');
    }

    public function test_the_main_rules_also_cover_the_javascript_type_the_server_uses(): void
    {
        $this->assertStringContainsString('ExpiresByType application/x-javascript "access plus 1 year"', file_get_contents(public_path('.htaccess')));
    }

    public function test_every_built_file_name_has_a_hash(): void
    {
        foreach (glob(public_path('build/assets/*')) as $file) {
            $this->assertMatchesRegularExpression('/-[A-Za-z0-9_-]{8}\.[a-z0-9]+$/', basename($file));
        }
    }
}
