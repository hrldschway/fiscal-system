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
                'id' => '1',
                'code' => '1-01',
                'account_group' => 'Assets',
                'major_account_group' => 'Cash and cash Equivalents'
            ],
            [
                'id' => '2',
                'code' => '1-02',
                'account_group' => 'Assets',
                'major_account_group' => 'Investments'
            ],
            [
                'id' => '3',
                'code' => '1-03',
                'account_group' => 'Assets',
                'major_account_group' => 'Receivables'
            ],
            [
                'id' => '4',
                'code' => '1-04',
                'account_group' => 'Assets',
                'major_account_group' => 'Inventories'
            ],
            [
                'id' => '5',
                'code' => '1-05',
                'account_group' => 'Assets',
                'major_account_group' => 'Investment Property'
            ],
            [
                'id' => '6',
                'code' => '1-07',
                'account_group' => 'Assets',
                'major_account_group' => 'Biological Assets'
            ],
            [
                'id' => '7',
                'code' => '1-08',
                'account_group' => 'Assets',
                'major_account_group' => 'Intagible Assets'
            ],
            [
                'id' => '8',
                'code' => '1-09',
                'account_group' => 'Assets',
                'major_account_group' => 'International Reserves'
            ],
            [
                'id' => '9',
                'code' => '1-10',
                'account_group' => 'Assets',
                'major_account_group' => 'Non-International Reserves Foreign Assets'
            ],
            [
                'id' => '10',
                'code' => '1-11',
                'account_group' => 'Assets',
                'major_account_group' => 'Non-Current Assets Held for Sale'
            ],
            [
                'id' => '11',
                'code' => '1-12',
                'account_group' => 'Assets',
                'major_account_group' => 'Deffered Tax Assets'
            ],
            [
                'id' => '12',
                'code' => '1-99',
                'account_group' => 'Assets',
                'major_account_group' => 'Other Assets'
            ],
            [
                'id' => '13',
                'code' => '2-01',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Financial Liabilities'
            ],
            [
                'id' => '14',
                'code' => '2-02',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Inter-Agency Payables'
            ],
            [
                'id' => '15',
                'code' => '2-03',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Intra-Agency Payables'
            ],
            [
                'id' => '16',
                'code' => '2-04',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Trust Liabilities'
            ],
            [
                'id' => '17',
                'code' => '2-05',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Deferred Credits / Unearned Income'
            ],
            [
                'id' => '18',
                'code' => '2-06',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Provisions'
            ],
            [
                'id' => '19',
                'code' => '2-07',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Currency Issued'
            ],
            [
                'id' => '20',
                'code' => '2-08',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Deposit Liabilities'
            ],
            [
                'id' => '21',
                'code' => '2-09',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Deferred Tax Liabilities'
            ],
            [
                'id' => '22',
                'code' => '2-99',
                'account_group' => 'Liabilities',
                'major_account_group' => 'Other Payables'
            ],
            [
                'id' => '23',
                'code' => '3-01',
                'account_group' => 'Equity',
                'major_account_group' => 'Government Equity'
            ],
            [
                'id' => '24',
                'code' => '3-02',
                'account_group' => 'Equity',
                'major_account_group' => 'Revaluation Surplus'
            ],
            [
                'id' => '25',
                'code' => '3-03',
                'account_group' => 'Equity',
                'major_account_group' => 'Intermediate Accounts'
            ],
            [
                'id' => '26',
                'code' => '3-04',
                'account_group' => 'Equity',
                'major_account_group' => 'Equity in Joint Venture'
            ],
            [
                'id' => '27',
                'code' => '3-06',
                'account_group' => 'Equity',
                'major_account_group' => 'Equity in Associates / Affiliates'
            ],
            [
                'id' => '28',
                'code' => '3-07',
                'account_group' => 'Equity',
                'major_account_group' => 'Retained Earnings/(Deficit)'
            ],
            [
                'id' => '29',
                'code' => '3-08',
                'account_group' => 'Equity',
                'major_account_group' => 'Stockholders Equity'
            ],
            [
                'id' => '30',
                'code' => '3-09',
                'account_group' => 'Equity',
                'major_account_group' => 'Cumulative Transalation Adjustment'
            ],
            [
                'id' => '31',
                'code' => '4-01',
                'account_group' => 'Revenue',
                'major_account_group' => 'Tax Revenue'
            ],
            [
                'id' => '32',
                'code' => '4-02',
                'account_group' => 'Revenue',
                'major_account_group' => 'Service and Business Income'
            ],
            [
                'id' => '33',
                'code' => '4-03',
                'account_group' => 'Revenue',
                'major_account_group' => 'Assistance and Subsidy'
            ],
            [
                'id' => '34',
                'code' => '4-04',
                'account_group' => 'Revenue',
                'major_account_group' => 'Shares, Grants and Donations'
            ],
            [
                'id' => '35',
                'code' => '4-05',
                'account_group' => 'Revenue',
                'major_account_group' => 'Gains'
            ],
            [
                'id' => '36',
                'code' => '4-06',
                'account_group' => 'Revenue',
                'major_account_group' => 'Other Non-Operating Income'
            ],
            [
                'id' => '37',
                'code' => '5-01',
                'account_group' => 'Expenses',
                'major_account_group' => 'Personnel Services'
            ],
            [
                'id' => '38',
                'code' => '5-02',
                'account_group' => 'Expenses',
                'major_account_group' => 'Maintenance and Other Operating Expenses'
            ],
            [
                'id' => '39',
                'code' => '5-03',
                'account_group' => 'Expenses',
                'major_account_group' => 'Financial Expenses'
            ],
            [
                'id' => '40',
                'code' => '5-04',
                'account_group' => 'Expenses',
                'major_account_group' => 'Direct Costs'
            ],
            [
                'id' => '41',
                'code' => '5-05',
                'account_group' => 'Expenses',
                'major_account_group' => 'Non-Cash Expenses'
            ],
        ]);
    }
}
