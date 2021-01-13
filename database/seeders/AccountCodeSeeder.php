<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AccountCode;

class AccountCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\AccountCode::insert([
            [
                'code' => '1-01',
                'account_group' => 'Assets',
                'major_account_group' => 'Cash and cash Equivalents'
            ],
            [
                'code' => '1-02',
                'account_group' => 'Assets',
                'major_account_group' => 'Investments'
            ],
            [
                'code' => '1-03',
                'account_group' => 'Assets',
                'major_account_group' => 'Receivables'
            ],
            [
                'code' => '1-04',
                'account_group' => 'Assets',
                'major_account_group' => 'Inventories'
            ],
            [
                'code' => '1-05',
                'account_group' => 'Assets',
                'major_account_group' => 'Investment Property'
            ],
            [
                'code' => '1-07',
                'account_group' => 'Assets',
                'major_account_group' => 'Biological Assets'
            ],
            [
                'code' => '1-08',
                'account_group' => 'Assets',
                'major_account_group' => 'Intagible Assets'
            ],
            [
                'code' => '1-09',
                'account_group' => 'Assets',
                'major_account_group' => 'International Reserves'
            ],
            [
                'code' => '1-10',
                'account_group' => 'Assets',
                'major_account_group' => 'Non-International Reserves Foreign Assets'
            ],
            [
                'code' => '1-11',
                'account_group' => 'Assets',
                'major_account_group' => 'Non-Current Assets Held for Sale'
            ],
            [
                'code' => '1-12',
                'account_group' => 'Assets',
                'major_account_group' => 'Deffered Tax Assets'
            ],
            [
                'code' => '1-99',
                'account_group' => 'Assets',
                'major_account_group' => 'Other Assets'
            ],
            [
                'code' => '2-01',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Financial Liabilities'
            ],
            [
                'code' => '2-02',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Inter-Agency Payables'
            ],
            [
                'code' => '2-03',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Intra-Agency Payables'
            ],
            [
                'code' => '2-04',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Trust Liabilities'
            ],
            [
                'code' => '2-05',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Deferred Credits / Unearned Income'
            ],
            [
                'code' => '2-06',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Provisions'
            ],
            [
                'code' => '2-07',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Currency Issued'
            ],
            [
                'code' => '2-08',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Deposit Liabilities'
            ],
            [
                'code' => '2-09',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Deferred Tax Liabilities'
            ],
            [
                'code' => '2-99',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Other Payables'
            ],
            [
                'code' => '3-01',
                'account_group' => 'Equity',
                'major_account_group' => 'Government Equity'
            ],
            [
                'code' => '3-02',
                'account_group' => 'Equity',
                'major_account_group' => 'Revaluation Surplus'
            ],
            [
                'code' => '3-03',
                'account_group' => 'Equity',
                'major_account_group' => 'Intermediate Accounts'
            ],
            [
                'code' => '3-04',
                'account_group' => 'Equity',
                'major_account_group' => 'Equity in Joint Venture'
            ],
            [
                'code' => '3-06',
                'account_group' => 'Equity',
                'major_account_group' => 'Equity in Associates / Affiliates'
            ],
            [
                'code' => '3-07',
                'account_group' => 'Equity',
                'major_account_group' => 'Retained Earnings/(Deficit)'
            ],
            [
                'code' => '3-08',
                'account_group' => 'Equity',
                'major_account_group' => 'Stockholders Equity'
            ],
            [
                'code' => '3-09',
                'account_group' => 'Equity',
                'major_account_group' => 'Cumulative Transalation Adjustment'
            ],
            [
                'code' => '4-01',
                'account_group' => 'Revenue',
                'major_account_group' => 'Tax Revenue'
            ],
            [
                'code' => '4-02',
                'account_group' => 'Revenue',
                'major_account_group' => 'Service and Business Income'
            ],
            [
                'code' => '4-03',
                'account_group' => 'Revenue',
                'major_account_group' => 'Assistance and Subsidy'
            ],
            [
                'code' => '4-04',
                'account_group' => 'Revenue',
                'major_account_group' => 'Shares, Grants and Donations'
            ],
            [
                'code' => '4-05',
                'account_group' => 'Revenue',
                'major_account_group' => 'Gains'
            ],
            [
                'code' => '4-06',
                'account_group' => 'Revenue',
                'major_account_group' => 'Other Non-Operating Income'
            ],
            [
                'code' => '5-01',
                'account_group' => 'Expenses',
                'major_account_group' => 'Personnel Services'
            ],
            [
                'code' => '5-02',
                'account_group' => 'Expenses',
                'major_account_group' => 'Maintenance and Other Operating Expenses'
            ],
            [
                'code' => '5-03',
                'account_group' => 'Expenses',
                'major_account_group' => 'Financial Expenses'
            ],
            [
                'code' => '5-04',
                'account_group' => 'Expenses',
                'major_account_group' => 'Direct Costs'
            ],
            [
                'code' => '5-05',
                'account_group' => 'Expenses',
                'major_account_group' => 'Non-Cash Expenses'
            ],
        ]);
    }
}
