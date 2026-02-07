<?php

namespace Core;

/**
 * PrintHelper - Utility class for generating print report components
 * Provides consistent headers, footers, reference numbers, and signature sections
 */
class PrintHelper
{
    /**
     * Generate a unique document reference number
     * Format: PREFIX-YYYYMMDD-XXX (e.g., RPT-20251215-001)
     *
     * @param string $prefix Report type prefix (e.g., LOG, STU, CRS, DLY, CMP)
     * @return string The generated reference number
     */
    public static function generateRefNumber(string $prefix = 'RPT'): string
    {
        $date = date('Ymd');
        $random = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        return strtoupper($prefix) . '-' . $date . '-' . $random;
    }

    /**
     * Get the base path for assets
     *
     * @return string The base path URL
     */
    public static function getBasePath(): string
    {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
        return $protocol . '://' . $host . $scriptPath;
    }

    /**
     * Generate the standard print header HTML
     *
     * @param string $title Report title
     * @param array $meta Additional metadata (date_range, filters, etc.)
     * @param bool $centered Whether to center the header
     * @return string HTML for the header
     */
    public static function getHeader(string $title, array $meta = [], bool $centered = false): string
    {
        $refNumber = self::generateRefNumber(substr($title, 0, 3));
        $currentDate = date('F j, Y, g:i A');
        $userName = $_SESSION['user_name'] ?? 'System';

        if ($centered) {
            $html = '<div class="print-header-centered">';
            $html .= '<h1>ISABELA STATE UNIVERSITY</h1>';
            $html .= '<h2>Roxas Campus - LIBRARY</h2>';
            $html .= '<h3>' . htmlspecialchars($title) . '</h3>';

            if (!empty($meta['date_range'])) {
                $html .= '<p style="margin-top: 10px;">Date Range: ' . htmlspecialchars($meta['date_range']) . '</p>';
            }

            $html .= '</div>';
        } else {
            $html = '<div class="print-header">';
            $html .= '<div class="logo">';
            $html .= '<img src="assets/img/school-logo.png" alt="ISU Logo">';
            $html .= '</div>';
            $html .= '<div class="header-text">';
            $html .= '<h1>ISABELA STATE UNIVERSITY - Roxas Campus</h1>';
            $html .= '<h2>LIBRARY</h2>';
            $html .= '<h3>' . htmlspecialchars($title) . '</h3>';
            $html .= '</div>';
            $html .= '</div>';
        }

        // Document metadata
        $html .= '<div class="document-meta">';
        $html .= '<div class="document-ref">REF: ' . $refNumber . '</div>';
        $html .= '<div class="document-date">Generated: ' . $currentDate . '</div>';
        $html .= '</div>';

        // Filters/meta info if provided
        if (!empty($meta['filters'])) {
            $html .= '<div class="report-filters">';
            $html .= '<strong>Filters Applied:</strong> ' . htmlspecialchars($meta['filters']);
            $html .= '</div>';
        }

        return $html;
    }

    /**
     * Generate summary statistics boxes
     *
     * @param array $stats Array of stats with keys: value, label, type (primary/success/warning/danger/info)
     * @return string HTML for stats summary
     */
    public static function getStatsSummary(array $stats): string
    {
        $html = '<div class="stats-summary">';

        foreach ($stats as $stat) {
            $type = $stat['type'] ?? 'primary';
            $html .= '<div class="stat-box ' . $type . '">';
            $html .= '<div class="stat-value">' . htmlspecialchars($stat['value']) . '</div>';
            $html .= '<div class="stat-label">' . htmlspecialchars($stat['label']) . '</div>';
            $html .= '</div>';
        }

        $html .= '</div>';
        return $html;
    }

    /**
     * Generate the standard print footer with optional signature section
     *
     * @param bool $includeSignatures Whether to include signature lines
     * @param array $signatories Custom signatory names/titles (defaults provided)
     * @return string HTML for the footer
     */
    public static function getFooter(bool $includeSignatures = true, array $signatories = []): string
    {
        $html = '';

        if ($includeSignatures) {
            $defaultSignatories = [
                ['name' => '', 'title' => 'Prepared by'],
                ['name' => '', 'title' => 'Noted by'],
                ['name' => '', 'title' => 'Approved by'],
            ];

            $signatories = !empty($signatories) ? $signatories : $defaultSignatories;

            $html .= '<div class="signature-section">';
            $html .= '<div class="signature-grid">';

            foreach ($signatories as $signatory) {
                $html .= '<div class="signature-box">';
                $html .= '<div class="signature-line"></div>';
                if (!empty($signatory['name'])) {
                    $html .= '<div class="signature-name">' . htmlspecialchars($signatory['name']) . '</div>';
                }
                $html .= '<div class="signature-title">' . htmlspecialchars($signatory['title']) . '</div>';
                $html .= '</div>';
            }

            $html .= '</div>';
            $html .= '</div>';
        }

        // Print info footer
        $userName = $_SESSION['user_name'] ?? 'Unknown';
        $currentDate = date('F j, Y, g:i A');

        $html .= '<div class="print-footer">';
        $html .= '<div>Printed by: ' . htmlspecialchars($userName) . '</div>';
        $html .= '<div>' . $currentDate . '</div>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Generate action buttons (Print and PDF download)
     *
     * @param string $pdfUrl URL for PDF download (optional)
     * @param string $backUrl URL for back button (optional)
     * @return string HTML for action buttons
     */
    public static function getActionButtons(?string $pdfUrl = null, ?string $backUrl = null): string
    {
        $html = '<div class="action-buttons no-print">';
        $html .= '<button class="btn-print" onclick="window.print();">Print Report</button>';

        if ($pdfUrl) {
            $html .= '<a href="' . htmlspecialchars($pdfUrl) . '" class="btn btn-pdf">Download PDF</a>';
        }

        if ($backUrl) {
            $html .= '<a href="' . htmlspecialchars($backUrl) . '" class="btn btn-back">Back</a>';
        }

        $html .= '</div>';
        return $html;
    }

    /**
     * Generate the HTML head section for print views
     *
     * @param string $title Page title
     * @param bool $landscape Whether to use landscape orientation
     * @return string HTML head section
     */
    public static function getHtmlHead(string $title, bool $landscape = false): string
    {
        $orientation = $landscape ? '@page { size: A4 landscape; margin: 1cm; }' : '';

        $html = '<!DOCTYPE html>' . "\n";
        $html .= '<html lang="en">' . "\n";
        $html .= '<head>' . "\n";
        $html .= '    <meta charset="UTF-8">' . "\n";
        $html .= '    <meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";
        $html .= '    <title>' . htmlspecialchars($title) . '</title>' . "\n";
        $html .= '    <link rel="stylesheet" href="assets/css/print.css">' . "\n";

        if ($landscape) {
            $html .= '    <style>' . $orientation . '</style>' . "\n";
        }

        $html .= '</head>' . "\n";
        $html .= '<body>' . "\n";

        return $html;
    }

    /**
     * Generate the HTML closing section for print views
     *
     * @param bool $autoPrint Whether to trigger print dialog automatically
     * @return string HTML closing section
     */
    public static function getHtmlClose(bool $autoPrint = false): string
    {
        $html = '';

        if ($autoPrint) {
            $html .= '<script>' . "\n";
            $html .= '    window.onload = function() { window.print(); };' . "\n";
            $html .= '</script>' . "\n";
        }

        $html .= '</body>' . "\n";
        $html .= '</html>' . "\n";

        return $html;
    }

    /**
     * Calculate the total for a column in a dataset
     *
     * @param array $data The dataset
     * @param string $column The column name to sum
     * @return int|float The sum
     */
    public static function sumColumn(array $data, string $column)
    {
        return array_sum(array_column($data, $column));
    }

    /**
     * Format a number for display
     *
     * @param mixed $number The number to format
     * @param int $decimals Number of decimal places
     * @return string Formatted number
     */
    public static function formatNumber($number, int $decimals = 0): string
    {
        return number_format((float)$number, $decimals);
    }

    /**
     * Calculate percentage change between two values
     *
     * @param float $oldValue The original value
     * @param float $newValue The new value
     * @return array Contains 'value' (percentage), 'direction' (up/down/neutral), 'formatted'
     */
    public static function calculatePercentageChange(float $oldValue, float $newValue): array
    {
        if ($oldValue == 0) {
            if ($newValue == 0) {
                return ['value' => 0, 'direction' => 'neutral', 'formatted' => '0%'];
            }
            return ['value' => 100, 'direction' => 'up', 'formatted' => '+100%'];
        }

        $change = (($newValue - $oldValue) / $oldValue) * 100;
        $direction = $change > 0 ? 'up' : ($change < 0 ? 'down' : 'neutral');
        $formatted = ($change >= 0 ? '+' : '') . number_format($change, 1) . '%';

        return [
            'value' => $change,
            'direction' => $direction,
            'formatted' => $formatted
        ];
    }
}
