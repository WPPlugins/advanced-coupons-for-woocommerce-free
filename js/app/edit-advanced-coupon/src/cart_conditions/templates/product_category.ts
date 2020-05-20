import { selected_multiple } from "../../helper";

declare var acfw_edit_coupon: any;
const { cart_condition_fields } = acfw_edit_coupon;

/**
 * Return product category condition field template markup.
 * 
 * @since 1.15 
 * 
 * @param data 
 */
export default function product_category_template( data: string[] = [] ): string {

    const { title, placeholder } = cart_condition_fields.product_category;

    return `
    <div class="product-category-field condition-field" data-type="product-category">
        <a class="remove-condition-field" href="javascript:void(0);"><i class="dashicons dashicons-trash"></i></a>
        <h3 class="condition-field-title">${ title }</h3>
        <div class="field-control">
            <select class="condition-value wc-enhanced-select" multiple data-placeholder="${ placeholder }">
                ${ category_options( data ) }
            </select>
        </div>
    </div>
    `;
}

/**
 * Get category options markup.
 * 
 * @since 1.15
 * 
 * @param data 
 */
function category_options( data: string[] = [] ): string {

    const { options } = cart_condition_fields.product_category;
    let markup: string = '';

    for ( let x in options ) {
        markup += `<option value="${ x }" ${ selected_multiple( data , x ) }>${ options[x] }</option>`
    }
        
    return markup;
}