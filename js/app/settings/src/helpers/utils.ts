// #region [Variables] =================================================================================================

declare var acfwAdminApp: any;
declare var location: any;

// #endregion [Variables]

export const getPathPrefix = function() {

    return acfwAdminApp.admin_url.replace( location.origin, '' );
};