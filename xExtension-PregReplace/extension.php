<?php

class PregReplaceExtension extends Minz_Extension
{
    #[\Override]
    public function init(): void
    {
	parent::init();

        $this->registerHook(Minz_HookType::EntryBeforeDisplay, array($this, 'makePregReplace'));
    }

    public function handleConfigureAction(): void {
        $this->registerTranslates();

        if (Minz_Request::isPost()) {
            $patterns = Minz_Request::paramString('patterns', '');
            $patList = array_values(array_filter(array_map('trim', explode("\n", $patterns))));
            $replaces = Minz_Request::paramString('replaces', '');
            $repList = array_values(array_filter(array_map('trim', explode("\n", $replaces))));
            $this->setUserConfigurationValue('pr_patterns', $patList);
            $this->setUserConfigurationValue('pr_replaces', $repList);
        }

        $this->patterns = $this->getUserConfigurationArray('pr_patterns', []);
        $this->replaces = $this->getUserConfigurationArray('pr_replaces', []);
    }

    function makePregReplace($entry)
    {
        $content = preg_replace(array('/ministro/', '/Flávio/', '/Bolsonaro/'), array('secretário', 'Flévio', 'Bolorilo'), $entry->content());
        $entry->_content($content);
        return $entry;
    }
}
