<?php

namespace PicoDb\Builder;

/**
 * Class AndConditionBuilder
 *
 * @package PicoDb\Builder
 */
class AndConditionBuilder extends OrConditionBuilder
{
    /**
     * Build SQL
     *
     * @access public
     * @return string
     */
    public function build()
    {
        return '('.implode(' AND ', $this->conditions).')';
    }
}
