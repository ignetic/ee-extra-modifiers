<?php

namespace Ignetic\ExtraModifiers\Tests;

use ExpressionEngine\Service\Template\Variables\ModifierInterface;

/**
 * Mirrors EE's Variables\Modifiers::register(): every name in addon.setup.php must resolve to
 * Namespace\Modifiers\Ucfirst(name) and implement ModifierInterface, or EE silently skips it.
 */
class RegistrationTest extends ModifierTestCase
{
    const CORE_MODIFIERS = array(
        'attr_safe', 'censor', 'currency', 'decrypt', 'encrypt', 'form_prep', 'json', 'length', 'limit',
        'number_format', 'ordinal', 'raw_content', 'replace', 'rot13', 'spellout', 'trim', 'url',
        'url_decode', 'url_encode', 'url_slug',
    );

    private function setup_file()
    {
        return require __DIR__ . '/../extra_modifiers/addon.setup.php';
    }

    public function testEveryModifierResolvesToAClass()
    {
        $setup = $this->setup_file();
        $this->assertNotEmpty($setup['modifiers']);

        foreach ($setup['modifiers'] as $name) {
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*$/D', $name, "$name: lower case, digits and underscores only");

            $fqcn = trim($setup['namespace'], '\\') . '\\Modifiers\\' . ucfirst($name);
            $this->assertTrue(class_exists($fqcn), "$name: class $fqcn not found");
            $this->assertArrayHasKey(ModifierInterface::class, class_implements($fqcn), "$name: must implement ModifierInterface");
        }
    }

    public function testNoNameClashesWithCore()
    {
        // A core modifier wins over an add-on one with the same name, so ours would never run
        foreach ($this->setup_file()['modifiers'] as $name) {
            $this->assertNotContains($name, self::CORE_MODIFIERS, "$name is already an EE core modifier");
        }
    }

    public function testEveryModifierIsDocumented()
    {
        $readme = file_get_contents(__DIR__ . '/../README.md');
        foreach ($this->setup_file()['modifiers'] as $name) {
            $this->assertStringContainsString("`:$name`", $readme, "$name: add a section to README.md");
        }
    }

    public function testVersionMatchesChangelog()
    {
        $version = $this->setup_file()['version'];
        $changelog = file_get_contents(__DIR__ . '/../CHANGELOG.md');
        $this->assertStringContainsString("## [$version]", $changelog, "CHANGELOG.md has no entry for $version");
    }
}
