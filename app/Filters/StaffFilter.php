<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Requires the signed-in user to be an admin or staff member.
 *
 * Apply after AuthFilter, which guarantees an active signed-in user
 * and refreshes the role stored in the session from the database.
 * Used for internal business data such as leads, which customers
 * must never see.
 */
class StaffFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! in_array(session()->get('user_role'), ['admin', 'staff'], true)) {
            $response = Services::response();
            $response->setStatusCode(403);
            $response->setBody(view('errors/forbidden', [
                'title' => 'Access denied',
            ]));

            return $response;
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
