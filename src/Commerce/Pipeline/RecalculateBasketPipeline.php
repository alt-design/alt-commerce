<?php

namespace AltDesign\AltCommerce\Commerce\Pipeline;

use AltDesign\AltCommerce\Commerce\Basket\Basket;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\CalculateLineItemSubtotals;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\CalculateLineItemTax;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\CalculateProductCouponsDiscounts;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\CalculateTaxItems;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\CalculateTotals;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\ClearDiscounts;
use AltDesign\AltCommerce\Commerce\Pipeline\RecalculateBasket\ValidateCoupons;

class RecalculateBasketPipeline
{
    /**
     * @var array<mixed>
     */
    protected static array $stages = [];

    /**
     * @var array<mixed>
     */
    protected array $builtInStages;

    public function __construct(
        protected ClearDiscounts                   $clearDiscounts,
        protected ValidateCoupons                  $validateCoupons,
        protected CalculateLineItemSubtotals       $calculateLineItemSubtotals,
        protected CalculateProductCouponsDiscounts $calculateProductCouponDiscounts,
        protected CalculateLineItemTax             $calculateLineItemTax,
        protected CalculateTaxItems                $calculateTaxItems,
        protected CalculateTotals                  $calculateTotals,
    )
    {
        $this->builtInStages = func_get_args();
    }

    public function handle(Basket $basket): void
    {
        foreach ([...self::$stages, ...$this->builtInStages] as $stage) {
            $stage->handle($basket);
        }
    }

    public static function register(object ...$job): void
    {
        array_push(self::$stages, ...$job);
    }

}