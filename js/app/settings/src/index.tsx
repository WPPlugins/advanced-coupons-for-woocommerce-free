// #region [Imports] ===================================================================================================

// Libraries
import React from "react";
import ReactDOM from "react-dom";
import { Provider } from "react-redux";
import { BrowserRouter, Route } from "react-router-dom";
import * as antd from "antd";

// Store
import initializeStore from "./store";

// CSS
import "antd/dist/antd.css";
import "./index.scss";

// Pages
import App from "./pages/App";

// Components
import CouponsNav from "./components/CouponsNav";

// Helpers
import axiosInstance from "./helpers/axios";
import { getPathPrefix } from "./helpers/utils";

// #endregion [Imports]

// #region [Variables] =================================================================================================

declare var acfwpElements: any;

const pathPrefix = getPathPrefix();
const store = initializeStore();

// if ACFWP is active, then we export our React instance and other required packages.
if ( parseInt( acfwpElements.is_active ) ) {
    acfwpElements.element = React;
    acfwpElements.antd = antd;
    acfwpElements.axiosIntance = axiosInstance;
    acfwpElements.getPathPrefix = getPathPrefix;
    acfwpElements.appStore = {
        'Provider' : Provider,
        'store'    : store
    };
}

// #endregion [Variables]

// #region [Component] =================================================================================================

// Render main app.
document.querySelectorAll("#acfw_admin_app").forEach((domContainer: any) => {
    ReactDOM.render(
        <Provider store={ store }>
            <BrowserRouter> 
                <Route path={`${ pathPrefix }admin.php`} component={App} />
            </BrowserRouter>
        </Provider>, 
        domContainer
    );
});

// Replace Advanced Coupons navigation in WP admin sidebar with a React app equivalent.
document.querySelectorAll("#toplevel_page_acfw-admin").forEach((domContainer: any) => {
    ReactDOM.render( 
    <Provider store={ store }>
        <BrowserRouter> 
            <Route path={`${ pathPrefix }admin.php`} component={CouponsNav} />
        </BrowserRouter>
    </Provider>, 
    domContainer );
});

// #endregion [Component]