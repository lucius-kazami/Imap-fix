export default {

    data(){
    
    },
    
    // взяли props и methods из компоненты MyDialog, 
    // в ней импортируем mixin toogleMixin
    
    props: {
        show: {
            type: Boolean,
            default: false,
        }
    },
    
    methods: {
        hideDialog(){
            this.$emit('update:show', false)
        }
    },
    
    // происходит перезаписывание маунта если он обьявлен и 
    // в компоненте и в миксине(импортированном в эту компоненту)
    // описано в Доке -> Примеси -> Слияние опций
    
    // mounted() {
    //     console.log('toggleMixin mixin mounted')
    // },
    
    };