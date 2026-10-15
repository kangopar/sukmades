import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import reports from './reports'
import territories from './territories'
import users from './users'
import assignments from './assignments'
import roles from './roles'
import reviews from './reviews'
import exports from './exports'
import identity from './identity'
import serviceCategories from './service-categories'
import catalogs from './catalogs'
import services from './services'
import standards from './standards'
import instruments from './instruments'
import configurations from './configurations'
import documents from './documents'
import followUps from './follow-ups'
import submissions from './submissions'
/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/admin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:18
 * @route '/admin'
 */
        dashboardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    dashboard.form = dashboardForm
/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
export const accessAudit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: accessAudit.url(options),
    method: 'get',
})

accessAudit.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
accessAudit.url = (options?: RouteQueryOptions) => {
    return accessAudit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
accessAudit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: accessAudit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
accessAudit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: accessAudit.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
    const accessAuditForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: accessAudit.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
        accessAuditForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: accessAudit.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
        accessAuditForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: accessAudit.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    accessAudit.form = accessAuditForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
export const operationalAudits = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operationalAudits.url(options),
    method: 'get',
})

operationalAudits.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
operationalAudits.url = (options?: RouteQueryOptions) => {
    return operationalAudits.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
operationalAudits.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operationalAudits.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
operationalAudits.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: operationalAudits.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
    const operationalAuditsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: operationalAudits.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
        operationalAuditsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operationalAudits.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FollowUpController::operationalAudits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
        operationalAuditsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operationalAudits.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    operationalAudits.form = operationalAuditsForm
const admin = {
    dashboard: Object.assign(dashboard, dashboard),
reports: Object.assign(reports, reports),
territories: Object.assign(territories, territories),
users: Object.assign(users, users),
assignments: Object.assign(assignments, assignments),
roles: Object.assign(roles, roles),
accessAudit: Object.assign(accessAudit, accessAudit),
reviews: Object.assign(reviews, reviews),
exports: Object.assign(exports, exports),
identity: Object.assign(identity, identity),
serviceCategories: Object.assign(serviceCategories, serviceCategories),
catalogs: Object.assign(catalogs, catalogs),
services: Object.assign(services, services),
standards: Object.assign(standards, standards),
instruments: Object.assign(instruments, instruments),
configurations: Object.assign(configurations, configurations),
documents: Object.assign(documents, documents),
followUps: Object.assign(followUps, followUps),
operationalAudits: Object.assign(operationalAudits, operationalAudits),
submissions: Object.assign(submissions, submissions),
}

export default admin