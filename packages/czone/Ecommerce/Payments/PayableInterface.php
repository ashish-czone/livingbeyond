<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 18/1/17
 * Time: 2:53 PM
 */

namespace Czone\Ecommerce\Payments;


interface PayableInterface
{

    /**
     * @return string
     */
    public function getOrderId();
    /**
     * Should be in eurocents for most payments providers.
     *
     * @return float
     */
    public function getAmount();
    /**
     * @return string
     */
    public function getDescription();

    /**
     * @return string
     */
    public function getCustomerEmail();

}