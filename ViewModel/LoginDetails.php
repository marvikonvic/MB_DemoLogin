<?php
declare(strict_types=1);

namespace MB\DemoLogin\ViewModel;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\DeploymentConfig;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

final class LoginDetails implements ArgumentInterface
{
    private const XML_PATH_ENABLED = 'mb_demo_login/general/enabled';
    private const XML_PATH_USERNAME = 'mb_demo_login/general/username';
    private const XML_PATH_PASSWORD = 'mb_demo_login/general/password';

    public function __construct(
        private readonly DeploymentConfig $deploymentConfig,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly EncryptorInterface $encryptor
    ) {
    }

    /** @return array{username: string, password: string}|null */
    public function getCredentials(): ?array
    {
        if (!$this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED)) {
            return null;
        }

        $username = $this->scopeConfig->getValue(self::XML_PATH_USERNAME);
        $encryptedPassword = $this->scopeConfig->getValue(self::XML_PATH_PASSWORD);
        if ($username === null && $encryptedPassword === null) {
            return $this->getLegacyCredentials();
        }

        if (!is_string($username) || trim($username) === ''
            || !is_string($encryptedPassword) || $encryptedPassword === ''
        ) {
            return null;
        }

        $password = $this->encryptor->decrypt($encryptedPassword);
        if (trim($password) === '') {
            return null;
        }

        return ['username' => trim($username), 'password' => $password];
    }

    /** @return array{username: string, password: string}|null */
    private function getLegacyCredentials(): ?array
    {
        $password = $this->deploymentConfig->get('stagento_demo_login/password');
        if (!is_string($password) || trim($password) === '') {
            return null;
        }

        return ['username' => 'demo_visitor', 'password' => $password];
    }
}
