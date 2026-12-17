<?php

namespace AltDesign\AltCommerce\Commerce\Pipeline;

use AltDesign\AltCommerce\Commerce\Basket\Basket;
use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCoupon\ValidateCouponDates;
use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCoupon\ValidateEligibleProducts;
use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCoupon\ValidateMinimumSpend;
use AltDesign\AltCommerce\Contracts\Coupon;
use AltDesign\AltCommerce\Contracts\Customer;
use AltDesign\AltCommerce\Exceptions\CouponNotValidException;


class ValidateCouponPipeline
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
       ValidateCouponDates $validateCouponDates,
       ValidateEligibleProducts $validateEligibleProducts,
       ValidateMinimumSpend $validateMinimumSpend,
    )
    {
        $this->builtInStages = func_get_args();
    }

    /**
     * @throws CouponNotValidException
     */
    public function handle(Coupon $coupon, Basket $basket, Customer|null $customer = null): void
    {
        foreach ([...self::$stages, ...$this->builtInStages] as $stage) {
            $stage->handle($coupon, $basket, $customer);
        }
    }

    public static function register(object ...$job): void
    {
        array_push(self::$stages, ...$job);
    }
}