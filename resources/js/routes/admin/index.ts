import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import reports from './reports'
import territories from './territories'
import users from './users'
import assignments from './assignments'
import roles from './roles'
import accessAudit930b1b from './access-audit'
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
import feedback from './feedback'
import followUps from './follow-ups'
import faq from './faq'
import operationalAuditsF39ce0 from './operational-audits'
import submissions from './submissions'
/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:22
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
 * @see app/Http/Controllers/Access/DashboardController.php:22
 * @route '/admin'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:22
 * @route '/admin'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:22
 * @route '/admin'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:22
 * @route '/admin'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:22
 * @route '/admin'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\DashboardController::__invoke
 * @see app/Http/Controllers/Access/DashboardController.php:22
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
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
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
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
accessAudit.url = (options?: RouteQueryOptions) => {
    return accessAudit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
accessAudit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: accessAudit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
accessAudit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: accessAudit.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
    const accessAuditForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: accessAudit.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
        accessAuditForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: accessAudit.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::accessAudit
 * @see app/Http/Controllers/Access/AuditLogController.php:31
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
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
export const visits = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: visits.url(options),
    method: 'get',
})

visits.definition = {
    methods: ["get","head"],
    url: '/admin/statistik-pengunjung',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
visits.url = (options?: RouteQueryOptions) => {
    return visits.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
visits.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: visits.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
visits.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: visits.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
    const visitsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: visits.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
        visitsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: visits.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\VisitorStatsController::visits
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
        visitsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: visits.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    visits.form = visitsForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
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
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
operationalAudits.url = (options?: RouteQueryOptions) => {
    return operationalAudits.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
operationalAudits.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operationalAudits.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
operationalAudits.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: operationalAudits.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
    const operationalAuditsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: operationalAudits.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
        operationalAuditsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operationalAudits.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalAudits
 * @see app/Http/Controllers/Access/AuditLogController.php:36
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
accessAudit: Object.assign(accessAudit, accessAudit930b1b),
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
feedback: Object.assign(feedback, feedback),
followUps: Object.assign(followUps, followUps),
faq: Object.assign(faq, faq),
visits: Object.assign(visits, visits),
operationalAudits: Object.assign(operationalAudits, operationalAuditsF39ce0),
submissions: Object.assign(submissions, submissions),
}

export default admin