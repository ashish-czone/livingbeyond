

const app = new Vue({
    el: '#app',
    data: {
        tmp_variable: 'Just added a temp variable',
        bool_disp: true,
        todos: [
            { text: 'Learn JavaScript' },
            { text: 'Learn Vue' },
            { text: 'Build something awesome' }
        ]
    },
    methods:{
        myFunction: function () {
            this.tmp_variable = this.tmp_variable.split('').reverse().join('')
        },
        addTodos: function () {
            this.todos.push( { text: 'New Todo - '+ new Date() });
        },
        removeTodos: function () {
            this.todos.splice(-1,1);
        }

    }
});


const app_2 = new Vue({
    el:'#app-2',
    data:{
        data_1: 'data 1 value'
    },
    methods:{

    }
});


const app_3 = new Vue({
    el:'#app-3',
    data:{
        data_2: 'data 1 value'
    },
    methods:{

    }
});


const app_4 = new Vue({
    el:'#app-4',
    data:{
        message: ''
    },
    methods:{

    }
});



const app_5 = new Vue({
    el:'#app-form',
    data:{
        message: ''
    },
    methods:{

    }
});



