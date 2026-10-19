import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/faq',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FaqController::index
 * @see app/Http/Controllers/Master/FaqController.php:19
 * @route '/admin/faq'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Master\FaqController::storeCategory
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
export const storeCategory = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCategory.url(options),
    method: 'post',
})

storeCategory.definition = {
    methods: ["post"],
    url: '/admin/faq/kategori',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FaqController::storeCategory
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
storeCategory.url = (options?: RouteQueryOptions) => {
    return storeCategory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::storeCategory
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
storeCategory.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCategory.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::storeCategory
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
    const storeCategoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeCategory.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::storeCategory
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
        storeCategoryForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeCategory.url(options),
            method: 'post',
        })
    
    storeCategory.form = storeCategoryForm
/**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:104
 * @route '/admin/faq'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/faq',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:104
 * @route '/admin/faq'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:104
 * @route '/admin/faq'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:104
 * @route '/admin/faq'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:104
 * @route '/admin/faq'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
export const show = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/faq/{faq}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
show.url = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { faq: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { faq: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    faq: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        faq: typeof args.faq === 'object'
                ? args.faq.id
                : args.faq,
                }

    return show.definition.url
            .replace('{faq}', parsedArgs.faq.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
show.get = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
show.head = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
    const showForm = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
        showForm.get = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FaqController::show
 * @see app/Http/Controllers/Master/FaqController.php:65
 * @route '/admin/faq/{faq}'
 */
        showForm.head = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Master\FaqController::update
 * @see app/Http/Controllers/Master/FaqController.php:113
 * @route '/admin/faq/{faq}'
 */
export const update = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/admin/faq/{faq}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Master\FaqController::update
 * @see app/Http/Controllers/Master/FaqController.php:113
 * @route '/admin/faq/{faq}'
 */
update.url = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { faq: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { faq: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    faq: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        faq: typeof args.faq === 'object'
                ? args.faq.id
                : args.faq,
                }

    return update.definition.url
            .replace('{faq}', parsedArgs.faq.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::update
 * @see app/Http/Controllers/Master/FaqController.php:113
 * @route '/admin/faq/{faq}'
 */
update.put = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::update
 * @see app/Http/Controllers/Master/FaqController.php:113
 * @route '/admin/faq/{faq}'
 */
    const updateForm = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::update
 * @see app/Http/Controllers/Master/FaqController.php:113
 * @route '/admin/faq/{faq}'
 */
        updateForm.put = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Master\FaqController::publish
 * @see app/Http/Controllers/Master/FaqController.php:122
 * @route '/admin/faq/{faq}/terbit'
 */
export const publish = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

publish.definition = {
    methods: ["post"],
    url: '/admin/faq/{faq}/terbit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FaqController::publish
 * @see app/Http/Controllers/Master/FaqController.php:122
 * @route '/admin/faq/{faq}/terbit'
 */
publish.url = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { faq: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { faq: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    faq: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        faq: typeof args.faq === 'object'
                ? args.faq.id
                : args.faq,
                }

    return publish.definition.url
            .replace('{faq}', parsedArgs.faq.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::publish
 * @see app/Http/Controllers/Master/FaqController.php:122
 * @route '/admin/faq/{faq}/terbit'
 */
publish.post = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::publish
 * @see app/Http/Controllers/Master/FaqController.php:122
 * @route '/admin/faq/{faq}/terbit'
 */
    const publishForm = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publish.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::publish
 * @see app/Http/Controllers/Master/FaqController.php:122
 * @route '/admin/faq/{faq}/terbit'
 */
        publishForm.post = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publish.url(args, options),
            method: 'post',
        })
    
    publish.form = publishForm
/**
* @see \App\Http\Controllers\Master\FaqController::unpublish
 * @see app/Http/Controllers/Master/FaqController.php:131
 * @route '/admin/faq/{faq}/turunkan'
 */
export const unpublish = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unpublish.url(args, options),
    method: 'post',
})

unpublish.definition = {
    methods: ["post"],
    url: '/admin/faq/{faq}/turunkan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FaqController::unpublish
 * @see app/Http/Controllers/Master/FaqController.php:131
 * @route '/admin/faq/{faq}/turunkan'
 */
unpublish.url = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { faq: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { faq: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    faq: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        faq: typeof args.faq === 'object'
                ? args.faq.id
                : args.faq,
                }

    return unpublish.definition.url
            .replace('{faq}', parsedArgs.faq.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::unpublish
 * @see app/Http/Controllers/Master/FaqController.php:131
 * @route '/admin/faq/{faq}/turunkan'
 */
unpublish.post = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unpublish.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::unpublish
 * @see app/Http/Controllers/Master/FaqController.php:131
 * @route '/admin/faq/{faq}/turunkan'
 */
    const unpublishForm = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: unpublish.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::unpublish
 * @see app/Http/Controllers/Master/FaqController.php:131
 * @route '/admin/faq/{faq}/turunkan'
 */
        unpublishForm.post = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: unpublish.url(args, options),
            method: 'post',
        })
    
    unpublish.form = unpublishForm
/**
* @see \App\Http\Controllers\Master\FaqController::archive
 * @see app/Http/Controllers/Master/FaqController.php:140
 * @route '/admin/faq/{faq}/arsip'
 */
export const archive = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archive.url(args, options),
    method: 'post',
})

archive.definition = {
    methods: ["post"],
    url: '/admin/faq/{faq}/arsip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FaqController::archive
 * @see app/Http/Controllers/Master/FaqController.php:140
 * @route '/admin/faq/{faq}/arsip'
 */
archive.url = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { faq: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { faq: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    faq: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        faq: typeof args.faq === 'object'
                ? args.faq.id
                : args.faq,
                }

    return archive.definition.url
            .replace('{faq}', parsedArgs.faq.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::archive
 * @see app/Http/Controllers/Master/FaqController.php:140
 * @route '/admin/faq/{faq}/arsip'
 */
archive.post = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archive.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::archive
 * @see app/Http/Controllers/Master/FaqController.php:140
 * @route '/admin/faq/{faq}/arsip'
 */
    const archiveForm = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: archive.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::archive
 * @see app/Http/Controllers/Master/FaqController.php:140
 * @route '/admin/faq/{faq}/arsip'
 */
        archiveForm.post = (args: { faq: number | { id: number } } | [faq: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: archive.url(args, options),
            method: 'post',
        })
    
    archive.form = archiveForm
const FaqController = { index, storeCategory, store, show, update, publish, unpublish, archive }

export default FaqController