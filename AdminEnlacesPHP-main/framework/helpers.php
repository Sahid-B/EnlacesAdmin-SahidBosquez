<?php
/**
 * Helper functions for the application.
 */

/**
 * Calcula estadísticas básicas de un conjunto de datos.
 *
 * @param array $links El array de arrays asociativos de links.
 * @param array $users El array de arrays asociativos de users.
 * @return array Un nuevo array con las estadísticas calculadas.
 */
function calculate_dashboard_stats(array $links, array $users): array
{
    $total_links = count($links);
    $total_users = count($users);

    $last_user_email = 'N/A';
    if (!empty($users)) {
        $last_user = end($users);
        if (is_array($last_user) && isset($last_user['email'])) {
            $last_user_email = $last_user['email'];
        } elseif (is_object($last_user) && isset($last_user->email)) {
            $last_user_email = $last_user->email;
        }
    }

    return [
        'total_links' => $total_links,
        'total_users' => $total_users,
        'last_user_email' => $last_user_email,
    ];
}
