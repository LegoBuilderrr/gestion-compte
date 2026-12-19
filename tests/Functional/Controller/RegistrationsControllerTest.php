<?php

namespace App\Tests\Functional\Controller;

use App\Tests\Functional\FunctionalTestCase;
use App\Tests\Support\Builder\UserBuilder;

/**
 * @internal
 */
class RegistrationsControllerTest extends FunctionalTestCase
{
    public function testTheListFiltersOnAnEndDate(): void
    {
        $client = static::createAuthenticatedClient(static::persist(UserBuilder::aUser()->withRoles('ROLE_FINANCE_MANAGER')->build()));
        $client->request('GET', '/registrations/?from=2026-01-01&to=2026-01-31');

        $this->assertSame(200, $client->getResponse()->getStatusCode());
    }
}
