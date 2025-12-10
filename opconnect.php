<?php

class OpConnect extends Module
{
    public function __construct()
    {
        $this->name = 'opconnect';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Jeremy Dobberman';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '9.0.0',
            'max' => '9.99.99',
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->trans('OpenPanel connect', [], 'Modules.Opconnect.Admin');
        $this->description = $this->trans('Connect your shop to OpenPanel.', [], 'Modules.Opconnect.Admin');

        $this->confirmUninstall = $this->trans('Are you sure you want to uninstall?', [], 'Modules.Opconnect.Admin');

        if (!Configuration::get('OPCONNECT_NAME')) {
            $this->warning = $this->trans('No name provided.', [], 'Modules.Opconnect.Admin');
        }
    }

    public function isUsingNewTranslationSystem(): bool
    {
        return true;
    }

    public function install()
    {
        if (Shop::isFeatureActive()) {
            Shop::setContext(Shop::CONTEXT_ALL);
        }

        return
            parent::install()
            && $this->registerHook('displayBeforeBodyClosingTag')
            && Configuration::updateValue('OPCONNECT_NAME', 'OpenPanel Connect');
    }

    public function uninstall()
    {
        return
            parent::uninstall()
            && $this->unregisterHook('displayBeforeBodyClosingTag')
            && Configuration::deleteByName('OPCONNECT_NAME');
    }

    public function getContent()
    {
        $route = $this->get('router')->generate('opconnect_config');
        Tools::redirectAdmin($route);
    }

    // Could also use displayAfterTitleTag to put it in the head section
    public function hookDisplayBeforeBodyClosingTag()
    {
        $this->context->smarty->assign([
            'opconnect_client_id' => Configuration::get('OPCONNECT_CLIENT_ID'),
            'opconnect_server_url' => Configuration::get('OPCONNECT_SERVER_URL'),
            'opconnect_track_attributes' => Configuration::get('OPCONNECT_TRACK_ATTRIBUTES'),
            'opconnect_track_screen_views' => Configuration::get('OPCONNECT_TRACK_SCREEN_VIEWS'),
            'opconnect_track_outgoing_links' => Configuration::get('OPCONNECT_TRACK_OUTGOING_LINKS'),
        ]);

        return $this->display(__FILE__, 'trackingtag.tpl');
    }
}
