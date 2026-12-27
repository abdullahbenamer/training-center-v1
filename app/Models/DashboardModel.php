<?php
declare(strict_types=1);

class DashboardModel extends Model
{
    /**
     * Return the total number of records for dashboard summary cards.
     */
    public function getSummaryCounts(): array
    {
        $sql = "
            SELECT
                (SELECT COUNT(*) FROM orders) AS orders_count,
                (SELECT COUNT(*) FROM quotations) AS quotations_count,
                (SELECT COUNT(*) FROM training_events) AS events_count,
                (SELECT COUNT(*) FROM training_groups) AS groups_count,
                (SELECT COUNT(*) FROM participants) AS participants_count
        ";

        $result = $this->fetchOne($sql);

        return [
            'orders'       => (int) ($result['orders_count'] ?? 0),
            'quotations'   => (int) ($result['quotations_count'] ?? 0),
            'events'       => (int) ($result['events_count'] ?? 0),
            'groups'       => (int) ($result['groups_count'] ?? 0),
            'participants' => (int) ($result['participants_count'] ?? 0),
        ];
    }
}