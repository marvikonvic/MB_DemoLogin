<?php
declare(strict_types=1);

namespace MB\DemoLogin\ViewModel;

use Magento\Framework\App\DeploymentConfig;
use Magento\Framework\View\Element\Block\ArgumentInterface;

final class LoginDetails implements ArgumentInterface
{
    public function __construct(private readonly DeploymentConfig $deploymentConfig)
    {
    }

    /** @return array{username: string, password: string}|null */
    public function getCredentials(): ?array
    {
        $password = $this->deploymentConfig->get('stagento_demo_login/password');
        if (!is_string($password) || trim($password) === '') {
            return null;
        }

        return ['username' => 'demo_visitor', 'password' => $password];
    }
}
