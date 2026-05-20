<?php

namespace App\Services;

class TailwindSetup
{
    /**
     * Run the external setup.py script and return its output.
     * This represents the third step in the chain: Route -> Controller -> Service
     */
    public function runSetup(): string
    {
        $python = 'py';
        $script = base_path('resources/css/tailwind/setup.py');
        if (!file_exists($script)) {
            return "setup.py not found at {$script}";
        }
        $cmd = escapeshellarg($python) . ' ' . escapeshellarg($script) . ' 2>&1';
        $output = shell_exec($cmd);
        return $output ?? '';
    }
}
