<?php
class DashboardService extends Service {
    private $dashboard;

    public function __construct(Dashboard $dashboard) {
        $this->dashboard = $dashboard;
    }

    public function getSummary(): array {
        return $this->dashboard->getSummary();
    }
}
