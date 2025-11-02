<?php

namespace PrestaShop\Module\OpConnect\Form;

use PrestaShop\PrestaShop\Core\Configuration\DataConfigurationInterface;
use PrestaShop\PrestaShop\Core\ConfigurationInterface;

final class AccountDataConfiguration implements DataConfigurationInterface
{
    public const OPCONNECT_CLIENT_ID = 'OPCONNECT_CLIENT_ID';
    public const OPCONNECT_SERVER_URL = 'OPCONNECT_SERVER_URL';
    public const OPCONNECT_TRACK_ATTRIBUTES = 'OPCONNECT_TRACK_ATTRIBUTES';
    public const OPCONNECT_TRACK_SCREEN_VIEWS = 'OPCONNECT_TRACK_SCREEN_VIEWS';
    public const OPCONNECT_TRACK_OUTGOING_LINKS = 'OPCONNECT_TRACK_OUTGOING_LINKS';

    /** var ConfigurationInterface */
    private $configuration;

    public function __construct(ConfigurationInterface $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getConfiguration(): array
    {
        $return = [];

        $return['clientId'] = $this->configuration->get(static::OPCONNECT_CLIENT_ID);
        $return['serverUrl'] = $this->configuration->get(static::OPCONNECT_SERVER_URL);
        $return['trackAttributes'] = $this->configuration->get(static::OPCONNECT_TRACK_ATTRIBUTES);
        $return['trackScreenViews'] = $this->configuration->get(static::OPCONNECT_TRACK_SCREEN_VIEWS);
        $return['trackOutgoingLinks'] = $this->configuration->get(static::OPCONNECT_TRACK_OUTGOING_LINKS);

        return $return;
    }

    public function updateConfiguration($configuration): array
    {
        $errors = [];

        if ($this->validateConfiguration($configuration)) {
            $this->configuration->set(static::OPCONNECT_CLIENT_ID, $configuration['clientId']);
            $configuration['serverUrl'] ? $this->configuration->set(static::OPCONNECT_SERVER_URL, $configuration['serverUrl']) : $this->configuration->set(static::OPCONNECT_SERVER_URL, 'https://openpanel.dev/op1.js');
            !empty($configuration['trackAttributes']) ? $this->configuration->set(static::OPCONNECT_TRACK_ATTRIBUTES, $configuration['trackAttributes']) : $this->configuration->set(static::OPCONNECT_TRACK_ATTRIBUTES, 0);
            !empty($configuration['trackScreenViews']) ? $this->configuration->set(static::OPCONNECT_TRACK_SCREEN_VIEWS, $configuration['trackScreenViews']) : $this->configuration->set(static::OPCONNECT_TRACK_SCREEN_VIEWS, 0);
            !empty($configuration['trackOutgoingLinks']) ? $this->configuration->set(static::OPCONNECT_TRACK_OUTGOING_LINKS, $configuration['trackOutgoingLinks']) : $this->configuration->set(static::OPCONNECT_TRACK_OUTGOING_LINKS, 0);
        }

        return $errors;
    }

    public function validateConfiguration($configuration): bool
    {
        if (isset($configuration['clientId'])) {
            $pattern = '/^[a-z,0-9]{8}-([a-z,0-9]{4}-){3}[a-z,0-9]{12}$/';
            if (preg_match($pattern, $configuration['clientId'])) {
                if (!isset($configuration['serverUrl']) || (filter_var($configuration['serverUrl'], FILTER_SANITIZE_URL))) {
                    return true;
                }
            };
        };

        return false;
    }
}
