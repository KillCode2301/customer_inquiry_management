<?php

namespace App;

enum InquiryCategory: string
{
    // Must stay in sync with the inquiries.category DB enum and public API docs.
    case TRADING = 'Trading';
    case MARKET_DATA = 'Market Data';
    case TECHNICAL_ISSUES = 'Technical Issues';
    case GENERAL_QUESTIONS = 'General Questions';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
