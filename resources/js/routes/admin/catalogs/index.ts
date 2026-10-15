import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import education001c63 from './education'
import occupation1d6907 from './occupation'
import domicile44f6dc from './domicile'
/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
export const education = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: education.url(options),
    method: 'get',
})

education.definition = {
    methods: ["get","head"],
    url: '/admin/master/pendidikan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
education.url = (options?: RouteQueryOptions) => {
    return education.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
education.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: education.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
education.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: education.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
    const educationForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: education.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
        educationForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: education.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
        educationForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: education.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    education.form = educationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
export const occupation = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: occupation.url(options),
    method: 'get',
})

occupation.definition = {
    methods: ["get","head"],
    url: '/admin/master/pekerjaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
occupation.url = (options?: RouteQueryOptions) => {
    return occupation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
occupation.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: occupation.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
occupation.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: occupation.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
    const occupationForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: occupation.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
        occupationForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: occupation.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
        occupationForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: occupation.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    occupation.form = occupationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
export const domicile = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: domicile.url(options),
    method: 'get',
})

domicile.definition = {
    methods: ["get","head"],
    url: '/admin/master/wilayah-administrasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
domicile.url = (options?: RouteQueryOptions) => {
    return domicile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
domicile.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: domicile.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
domicile.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: domicile.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
    const domicileForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: domicile.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
        domicileForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: domicile.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
        domicileForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: domicile.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    domicile.form = domicileForm
const catalogs = {
    education: Object.assign(education, education001c63),
occupation: Object.assign(occupation, occupation1d6907),
domicile: Object.assign(domicile, domicile44f6dc),
}

export default catalogs