<?php

namespace AltDesign\AltCommerce\Tests\Unit\Commerce\Pipeline;

use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCoupon\ValidateCouponDates;
use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCoupon\ValidateEligibleProducts;
use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCoupon\ValidateMinimumSpend;
use AltDesign\AltCommerce\Commerce\Pipeline\ValidateCouponPipeline;
use AltDesign\AltCommerce\Contracts\Coupon;
use AltDesign\AltCommerce\Tests\Support\CommerceHelper;
use AltDesign\AltCommerce\Tests\Unit\TestCase;
use Mockery;

class ValidateCouponPipelineTest extends TestCase
{
    use CommerceHelper;

    public function test_each_built_in_stage_runs_once_however_many_pipelines_have_been_created(): void
    {
        $this->createBasket();

        $validateCouponDates = new class extends ValidateCouponDates
        {
            public int $runs = 0;

            public function handle(Coupon $coupon): void
            {
                $this->runs++;
            }
        };

        $validateEligibleProducts = Mockery::mock(ValidateEligibleProducts::class);
        $validateEligibleProducts->allows('handle');

        $createPipeline = fn () => new ValidateCouponPipeline($validateCouponDates, $validateEligibleProducts, new ValidateMinimumSpend());

        $createPipeline();
        $createPipeline()->handle($this->createProductCoupon('10OFF', '10% off', 10, isPercentage: true), $this->basket);

        $this->assertSame(1, $validateCouponDates->runs);
    }
}
