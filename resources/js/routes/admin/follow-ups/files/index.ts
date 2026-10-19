import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
export const download = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/admin/tindak-lanjut/{followUp}/berkas/{file}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
download.url = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    followUp: args[0],
                    file: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        followUp: typeof args.followUp === 'object'
                ? args.followUp.id
                : args.followUp,
                                file: typeof args.file === 'object'
                ? args.file.id
                : args.file,
                }

    return download.definition.url
            .replace('{followUp}', parsedArgs.followUp.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
download.get = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
download.head = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
    const downloadForm = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
        downloadForm.get = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FollowUpController::download
 * @see app/Http/Controllers/Master/FollowUpController.php:239
 * @route '/admin/tindak-lanjut/{followUp}/berkas/{file}'
 */
        downloadForm.head = (args: { followUp: number | { id: number }, file: number | { id: number } } | [followUp: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    download.form = downloadForm
const files = {
    download: Object.assign(download, download),
}

export default files