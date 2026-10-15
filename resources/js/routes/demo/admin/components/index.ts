import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
export const ui = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ui.url(options),
    method: 'get',
})

ui.definition = {
    methods: ["get","head"],
    url: '/demo/admin/komponen/ui',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
ui.url = (options?: RouteQueryOptions) => {
    return ui.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
ui.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ui.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
ui.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ui.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
    const uiForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: ui.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
        uiForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: ui.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/ui'
 */
        uiForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: ui.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    ui.form = uiForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
export const form = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: form.url(options),
    method: 'get',
})

form.definition = {
    methods: ["get","head"],
    url: '/demo/admin/komponen/form',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
form.url = (options?: RouteQueryOptions) => {
    return form.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
form.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: form.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
form.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: form.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
    const formForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: form.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
        formForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: form.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/form'
 */
        formForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: form.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    form.form = formForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
export const table = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: table.url(options),
    method: 'get',
})

table.definition = {
    methods: ["get","head"],
    url: '/demo/admin/komponen/tabel',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
table.url = (options?: RouteQueryOptions) => {
    return table.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
table.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: table.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
table.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: table.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
    const tableForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: table.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
        tableForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: table.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen/tabel'
 */
        tableForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: table.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    table.form = tableForm
const components = {
    ui: Object.assign(ui, ui),
form: Object.assign(form, form),
table: Object.assign(table, table),
}

export default components