<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Panggil service session
        $session = session();

        // Cek apakah pengguna sudah login DAN memiliki role 'admin'
        if (!$session->get('user_id') || $session->get('role') !== 'admin') {
            // Jika tidak, arahkan ke halaman login atau dashboard pengguna
            // Jika belum login sama sekali, arahkan ke login
            if (!$session->get('user_id')) {
                return redirect()->to(route_to('login'))->with('error', 'Anda harus login terlebih dahulu.');
            }
            // Jika sudah login tapi bukan admin, arahkan ke dashboard pengguna
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman ini.');
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi yang perlu dilakukan setelah controller
    }
}
