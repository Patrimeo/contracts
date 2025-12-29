<?php

namespace Patrimeo\Contracts\Enums;

enum Capability: string
{
    case ASSET_BALANCE = 'asset_balance';
    case ASSET_TRANSACTIONS = 'asset_transactions';
    case VALUATION = 'valuation';
}
